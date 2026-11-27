document.addEventListener("DOMContentLoaded", () => {
  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

  /* ------------------------------------------------------------------
     Navigation helpers (file-per-page URLs)
     ------------------------------------------------------------------ */
  const nestedPage = ["/dashboard/", "/transfers/", "/wallet/", "/account/"].some((folder) =>
    location.pathname.includes(folder),
  );
  const rootPrefix = nestedPage ? "../" : "";
  const routes = {
    splash: "splash.php",
    welcome: "welcome.php",
    login: "login.php",
    register: "register.php",
    otp: "verify-otp.php",
    home: "dashboard/index.php",
    transfer: "transfers/index.php",
    banks: "transfers/banks.php",
    recipient: "transfers/recipient.php",
    confirm: "transfers/confirmation.php",
    payment: "transfers/payment.php",
    pin: "transfers/pin.php",
    success: "transfers/success.php",
    history: "dashboard/transactions.php",
    transaction: "dashboard/transaction.php",
    beneficiaries: "dashboard/beneficiaries.php",
    fund: "wallet/fund.php",
    withdraw: "wallet/withdraw.php",
    profile: "account/profile.php",
    settings: "account/settings.php",
    security: "account/security.php",
    notifications: "dashboard/notifications.php",
    support: "account/support.php",
  };
  const route = (name) => rootPrefix + routes[name];

  /* ------------------------------------------------------------------
     Transfer flow state (survives page loads within the session)
     ------------------------------------------------------------------ */
  const STATE_KEY = "veyra.transfer";

  const loadState = () => {
    try {
      return { amount: "", bank: "", bankCode: "", recipient: "", account: "", ...JSON.parse(sessionStorage.getItem(STATE_KEY) || "{}") };
    } catch {
      return { amount: "", bank: "", bankCode: "", recipient: "", account: "" };
    }
  };

  const state = loadState();
  const saveState = () => {
    try {
      sessionStorage.setItem(STATE_KEY, JSON.stringify(state));
    } catch {
      /* private mode — state stays in memory */
    }
  };

  const formatMoney = (amount) =>
    "₦" + Number(amount || 0).toLocaleString("en-NG", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    });

  /* ------------------------------------------------------------------
     Off-canvas drawer
     ------------------------------------------------------------------ */
  const sidebar = $("#sidebar");
  const backdrop = $("#sidebar-backdrop");
  const setDrawer = (open) => {
    sidebar?.classList.toggle("open", open);
    backdrop?.classList.toggle("show", open);
    document.body.style.overflow = open ? "hidden" : "";
  };

  $("#mobile-menu")?.addEventListener("click", () => setDrawer(true));
  $("#sidebar-close")?.addEventListener("click", () => setDrawer(false));
  backdrop?.addEventListener("click", () => setDrawer(false));
  sidebar?.querySelectorAll("a").forEach((link) => link.addEventListener("click", () => setDrawer(false)));
  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") setDrawer(false);
  });

  /* ------------------------------------------------------------------
     Amount entry
     ------------------------------------------------------------------ */
  const amountInput = $("#transfer-amount");
  if (amountInput && state.amount) amountInput.value = state.amount;

  $$("[data-amount]").forEach((button) =>
    button.addEventListener("click", () => {
      if (amountInput) {
        amountInput.value = button.dataset.amount;
        amountInput.focus();
        state.amount = button.dataset.amount;
        saveState();
      }
    }),
  );

  amountInput?.addEventListener("input", () => {
    state.amount = amountInput.value;
    saveState();
  });

  amountInput?.closest("form")?.addEventListener("submit", () => {
    state.amount = amountInput.value;
    saveState();
  });

  /* ------------------------------------------------------------------
     Bank picker + search
     ------------------------------------------------------------------ */
  $$("[data-bank]").forEach((button) =>
    button.addEventListener("click", () => {
      state.bank = button.dataset.bank;
      saveState();
    }),
  );

  const bankSearch = $("#bank-search");
  if (bankSearch) {
    bankSearch.addEventListener("input", () => {
      const query = bankSearch.value.toLowerCase();
      $$("[data-bank]").forEach((button) => {
        button.hidden = !button.dataset.bank.toLowerCase().includes(query);
      });
    });
  }

  const selectedName = $("#selected-bank-name");
  const selectedLogo = $("#selected-bank-logo");
  if (selectedName) selectedName.textContent = state.bank || "Select a bank";
  if (selectedLogo) selectedLogo.textContent = state.bank ? state.bank.charAt(0) : "—";

  /* ------------------------------------------------------------------
     Recipient details
     ------------------------------------------------------------------ */
  const accountInput = $("#account-number");
  const accountResolved = $("#account-resolve");
  if (accountInput && state.account) accountInput.value = state.account;

  let resolveTimer = null;
  accountInput?.addEventListener("input", () => {
    const account = accountInput.value.replace(/\D/g, "").slice(0, 10);
    accountInput.value = account;
    if (!state.bankCode || account.length !== 10) {
      accountResolved?.classList.remove("show");
      if (recipientName) recipientName.value = "";
      return;
    }

    clearTimeout(resolveTimer);
    resolveTimer = setTimeout(async () => {
      accountResolved?.classList.add("show");
      if (accountResolved) accountResolved.innerHTML = '<span class="spinner"></span> Resolving…';
      try {
        const response = await fetch(`resolve.php?account=${encodeURIComponent(account)}&bank_code=${encodeURIComponent(state.bankCode)}`);
        const payload = await response.json();
        if (!response.ok || !payload.ok) throw new Error(payload.error || "Account could not be resolved.");
        if (accountResolved) accountResolved.innerHTML = `<i class="bi bi-check-circle-fill"></i> ${payload.name}`;
        if (recipientName) {
          recipientName.value = payload.name;
          recipientName.readOnly = true;
          state.recipient = payload.name;
          saveState();
        }
      } catch (error) {
        if (accountResolved) accountResolved.innerHTML = `<i class="bi bi-x-circle-fill"></i> ${error.message}`;
        if (recipientName) {
          recipientName.value = "";
          recipientName.readOnly = false;
        }
      }
    }, 400);
  });

  const recipientName = $("#recipient-name");
  if (recipientName && state.recipient) recipientName.value = state.recipient;

  const recipientForm = recipientName?.closest("form");
  recipientForm?.addEventListener("submit", () => {
    state.account = accountInput?.value || "";
    state.recipient = recipientName?.value || "";
    saveState();
  });

  /* ------------------------------------------------------------------
     Review + receipt fill
     ------------------------------------------------------------------ */
  const fee = 10;
  const set = (selector, text) => {
    const node = $(selector);
    if (node) node.textContent = text;
  };

  set("#review-amount", formatMoney(state.amount));
  set("#review-recipient", state.recipient || "Recipient");
  set("#review-bank", state.bank || "Selected bank");
  set("#review-account", state.account || "—");
  set("#review-total", formatMoney(Number(state.amount) + fee));
  set("#success-amount", formatMoney(state.amount));
  set("#success-recipient", state.recipient || "Recipient");

  /* ------------------------------------------------------------------
     PIN / OTP digit boxes
     ------------------------------------------------------------------ */
  [".pin-dots input", ".otp-inputs input"].forEach((selector) => {
    $$(selector).forEach((input, index, inputs) => {
      input.addEventListener("input", () => {
        input.value = input.value.replace(/\D/g, "").slice(-1);
        if (input.value && inputs[index + 1]) inputs[index + 1].focus();
      });
      input.addEventListener("keydown", (event) => {
        if (event.key === "Backspace" && !input.value && inputs[index - 1]) {
          inputs[index - 1].focus();
        }
      });
    });
  });

  /* ------------------------------------------------------------------
     Balance visibility
     ------------------------------------------------------------------ */
  const toggle = $("#toggle-balance");
  if (toggle) {
    const amount = $(".balance-amount");
    amount.dataset.original = amount.innerHTML;
    let hidden = false;
    toggle.addEventListener("click", () => {
      hidden = !hidden;
      amount.innerHTML = hidden ? "••••••••" : amount.dataset.original;
      toggle.innerHTML = hidden ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    });
  }

  /* ------------------------------------------------------------------
     Password visibility
     ------------------------------------------------------------------ */
  $(".password-toggle")?.addEventListener("click", (event) => {
    const button = event.currentTarget;
    const input = button.parentElement.querySelector("input");
    const showing = input.type === "text";
    input.type = showing ? "password" : "text";
    button.innerHTML = showing ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
  });

  /* ------------------------------------------------------------------
     Profile edit
     ------------------------------------------------------------------ */
  const edit = $("#edit-profile");
  if (edit) {
    edit.addEventListener("click", () => {
      const inputs = $$(".profile-form input");
      const editing = inputs.some((input) => input.disabled);
      inputs.forEach((input) => (input.disabled = !editing));
      edit.innerHTML = editing
        ? '<i class="bi bi-check2"></i> Save'
        : '<i class="bi bi-pencil"></i> Edit';
    });
  }

  /* ------------------------------------------------------------------
     Misc
     ------------------------------------------------------------------ */
  const search = $("#transaction-search");
  if (search) {
    search.addEventListener("input", () => {
      $$(".transaction-row").forEach((row) => {
        row.hidden = !row.dataset.search.includes(search.value.toLowerCase());
      });
    });
  }

  const resend = $("#resend-code");
  if (resend) {
    resend.addEventListener("click", (event) => {
      event.preventDefault();
      resend.textContent = "Code sent";
    });
  }

  /* ------------------------------------------------------------------
     Banks API integration
     ------------------------------------------------------------------ */
  const bankList = $("#bank-list");
  if (bankList) {
    fetch("../api/banks.php", { headers: { Accept: "application/json" } })
      .then(async (response) => {
        const payload = await response.json();
        if (!response.ok || !payload.ok) throw new Error(payload.error || "Unable to fetch banks.");
        return payload.banks;
      })
      .then((banks) => {
        bankList.innerHTML = "";
        if (!banks.length) {
          bankList.innerHTML = '<div class="empty-hint">No Nigerian banks are available.</div>';
          return;
        }
        banks.forEach((bank, index) => {
          const link = document.createElement("a");
          link.className = "bank-option";
          link.href = "recipient.php";
          link.dataset.bank = bank.name;
          link.dataset.bankCode = bank.code;
          link.innerHTML = `<span class="bank-logo bank-${index % 5}">${bank.name.charAt(0)}</span><b>${bank.name}</b><i class="bi bi-chevron-right"></i>`;
          link.addEventListener("click", () => {
            state.bank = bank.name;
            state.bankCode = bank.code;
            saveState();
          });
          bankList.appendChild(link);
        });
      })
      .catch((error) => {
        bankList.innerHTML = `<div class="empty-hint"><i class="bi bi-exclamation-circle"></i><span>${error.message}</span></div>`;
      });
  }
});
