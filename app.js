/*
   Handles: Auth, Data, Wallet, Transactions
    */

const GATE = {
  // ========== Exchange Rates (Simulated) ==========
  exchangeRates: {
    INR: { name: "Indian Rupee",       symbol: "₹", flag: "🇮🇳", rate: 1.0000 },
    USD: { name: "US Dollar",          symbol: "$", flag: "🇺🇸", rate: 0.01190 },
    EUR: { name: "Euro",               symbol: "€", flag: "🇪🇺", rate: 0.01095 },
    GBP: { name: "British Pound",      symbol: "£", flag: "🇬🇧", rate: 0.00945 },
    JPY: { name: "Japanese Yen",       symbol: "¥", flag: "🇯🇵", rate: 1.7800 },
    CNY: { name: "Chinese Yuan",       symbol: "¥", flag: "🇨🇳", rate: 0.08650 },
    AED: { name: "UAE Dirham",         symbol: "د.إ", flag: "🇦🇪", rate: 0.04370 },
    AUD: { name: "Australian Dollar",  symbol: "A$", flag: "🇦🇺", rate: 0.01830 },
    CAD: { name: "Canadian Dollar",    symbol: "C$", flag: "🇨🇦", rate: 0.01620 },
    SGD: { name: "Singapore Dollar",   symbol: "S$", flag: "🇸🇬", rate: 0.01600 },
  },
  // ========== Default Wallets ==========
  defaultWallets: {
    INR: 500000,
    USD: 2500,
    EUR: 2000,
    GBP: 1500,
    JPY: 150000,
    CNY: 8000,
  },

  // ========== Init ==========
  init() {
    this.initStorage();
    this.updateNavbar();
  },

  initStorage() {
    if (!localStorage.getItem("gate_users")) {
      const defaultUser = {
        id: "USR001",
        name: "Anil Jain",
        email: "anil@gate.com",
        password: "password123",
        createdAt: new Date().toISOString(),
      };
      localStorage.setItem("gate_users", JSON.stringify([defaultUser]));
    }

    if (!localStorage.getItem("gate_wallets")) {
      localStorage.setItem("gate_wallets", JSON.stringify({
        USR001: { ...this.defaultWallets }
      }));
    }

    if (!localStorage.getItem("gate_transactions")) {
      const sampleTx = this.generateSampleTransactions();
      localStorage.setItem("gate_transactions", JSON.stringify(sampleTx));
    }
  },

  generateSampleTransactions() {
    const now = Date.now();
    return [
      { id: "TXN001", userId: "USR001", type: "exchange", from: "INR", to: "USD", fromAmount: 50000, toAmount: 595, rate: 0.0119, status: "completed", date: new Date(now - 86400000 * 1).toISOString() },
      { id: "TXN002", userId: "USR001", type: "exchange", from: "USD", to: "EUR", fromAmount: 200, toAmount: 184, rate: 0.92, status: "completed", date: new Date(now - 86400000 * 2).toISOString() },
      { id: "TXN003", userId: "USR001", type: "exchange", from: "INR", to: "GBP", fromAmount: 100000, toAmount: 945, rate: 0.00945, status: "completed", date: new Date(now - 86400000 * 3).toISOString() },
      { id: "TXN004", userId: "USR001", type: "exchange", from: "EUR", to: "JPY", fromAmount: 500, toAmount: 81250, rate: 162.5, status: "completed", date: new Date(now - 86400000 * 4).toISOString() },
      { id: "TXN005", userId: "USR001", type: "exchange", from: "GBP", to: "INR", fromAmount: 300, toAmount: 31746, rate: 105.82, status: "completed", date: new Date(now - 86400000 * 5).toISOString() },
      { id: "TXN006", userId: "USR001", type: "exchange", from: "INR", to: "CNY", fromAmount: 75000, toAmount: 6487, rate: 0.0865, status: "pending", date: new Date(now - 86400000 * 6).toISOString() },
      { id: "TXN007", userId: "USR001", type: "exchange", from: "JPY", to: "USD", fromAmount: 50000, toAmount: 334.8, rate: 0.006696, status: "completed", date: new Date(now - 86400000 * 7).toISOString() },
      { id: "TXN008", userId: "USR001", type: "exchange", from: "USD", to: "INR", fromAmount: 1000, toAmount: 84034, rate: 84.034, status: "completed", date: new Date(now - 86400000 * 8).toISOString() },
    ];
  },
  // ========== Auth Functions ==========
  login(email, password) {
    const users = JSON.parse(localStorage.getItem("gate_users") || "[]");
    const user = users.find(u => u.email === email && u.password === password);
    if (user) {
      sessionStorage.setItem("gate_session", JSON.stringify({ userId: user.id, name: user.name, email: user.email }));
      return { success: true, user };
    }
    return { success: false, message: "Invalid email or password" };
  },
  register(name, email, password) {
    const users = JSON.parse(localStorage.getItem("gate_users") || "[]");
    if (users.find(u => u.email === email)) {
      return { success: false, message: "Email already registered" };
    }
    const newUser = {
      id: "USR" + String(users.length + 1).padStart(3, "0"),
      name, email, password,
      createdAt: new Date().toISOString(),
    };
    users.push(newUser);
    localStorage.setItem("gate_users", JSON.stringify(users));

    // Create wallets for new user
    const wallets = JSON.parse(localStorage.getItem("gate_wallets") || "{}");
    wallets[newUser.id] = { ...this.defaultWallets };
    localStorage.setItem("gate_wallets", JSON.stringify(wallets));

    sessionStorage.setItem("gate_session", JSON.stringify({ userId: newUser.id, name: newUser.name, email: newUser.email }));
    return { success: true, user: newUser };
  },

  logout() {
    sessionStorage.removeItem("gate_session");
    window.location.href = "login.html";
  },
  getSession() {
    const session = sessionStorage.getItem("gate_session");
    return session ? JSON.parse(session) : null;
  },
  isLoggedIn() {
    return !!this.getSession();
  },
  requireAuth() {
    if (!this.isLoggedIn()) {
      window.location.href = "login.html";
      return false;
    }
    return true;
  },
  // ========== Wallet Functions ==========
  getWallets() {
    const session = this.getSession();
    if (!session) return {};
    const wallets = JSON.parse(localStorage.getItem("gate_wallets") || "{}");
    return wallets[session.userId] || {};
  },
  getWalletBalance(currency) {
    const wallets = this.getWallets();
    return wallets[currency] || 0;
  },

  getTotalBalanceINR() {
    const wallets = this.getWallets();
    let total = 0;
    for (const [code, balance] of Object.entries(wallets)) {
      const rate = this.exchangeRates[code]?.rate || 0;
      total += balance / rate; // Convert to INR
    }
    return total;
  },

  updateWalletBalance(currency, newBalance) {
    const session = this.getSession();
    if (!session) return false;
    const wallets = JSON.parse(localStorage.getItem("gate_wallets") || "{}");
    if (!wallets[session.userId]) wallets[session.userId] = {};
    wallets[session.userId][currency] = newBalance;
    localStorage.setItem("gate_wallets", JSON.stringify(wallets));
    return true;
  },
  // ========== Exchange Functions ==========
  getExchangeRate(from, to) {
    const fromRate = this.exchangeRates[from]?.rate;
    const toRate = this.exchangeRates[to]?.rate;
    if (!fromRate || !toRate) return 0;
    return toRate / fromRate;
  },

  convertCurrency(amount, from, to) {
    const rate = this.getExchangeRate(from, to);
    return {
      convertedAmount: parseFloat((amount * rate).toFixed(4)),
      rate: rate,
    };
  },
  executeExchange(fromCurrency, toCurrency, amount) {
    const session = this.getSession();
    if (!session) return { success: false, message: "Not authenticated" };

    const fromBalance = this.getWalletBalance(fromCurrency);
    if (fromBalance < amount) {
      return { success: false, message: "Insufficient balance in " + fromCurrency + " wallet" };
    }

    const { convertedAmount, rate } = this.convertCurrency(amount, fromCurrency, toCurrency);
    // Update balances
    this.updateWalletBalance(fromCurrency, parseFloat((fromBalance - amount).toFixed(4)));
    const toBalance = this.getWalletBalance(toCurrency);
    this.updateWalletBalance(toCurrency, parseFloat((toBalance + convertedAmount).toFixed(4)));

    // Log transaction
    const txn = {
      id: "TXN" + String(Date.now()).slice(-8),
      userId: session.userId,
      type: "exchange",
      from: fromCurrency,
      to: toCurrency,
      fromAmount: amount,
      toAmount: convertedAmount,
      rate: rate,
      status: "completed",
      date: new Date().toISOString(),
    };
    const transactions = JSON.parse(localStorage.getItem("gate_transactions") || "[]");
    transactions.unshift(txn);
    localStorage.setItem("gate_transactions", JSON.stringify(transactions));

    return { success: true, transaction: txn };
  },
  // ========== Transaction Functions ==========
  getTransactions(limit = null) {
    const session = this.getSession();
    if (!session) return [];
    const allTx = JSON.parse(localStorage.getItem("gate_transactions") || "[]");
    const userTx = allTx.filter(tx => tx.userId === session.userId);
    return limit ? userTx.slice(0, limit) : userTx;
  },
  getTransactionStats() {
    const transactions = this.getTransactions();
    const now = new Date();
    const thisMonth = transactions.filter(tx => {
      const txDate = new Date(tx.date);
      return txDate.getMonth() === now.getMonth() && txDate.getFullYear() === now.getFullYear();
    });
    return {
      total: transactions.length,
      thisMonth: thisMonth.length,
      totalVolume: transactions.reduce((sum, tx) => sum + tx.fromAmount, 0),
    };
  },
  // ========== UI Helpers ==========
  updateNavbar() {
    // Navbar scroll effect
    window.addEventListener("scroll", () => {
      const navbar = document.querySelector(".navbar");
      if (navbar) {
        navbar.classList.toggle("scrolled", window.scrollY > 20);
      }
    });
  },
  showToast(message, type = "success") {
    const existing = document.querySelector(".toast");
    if (existing) existing.remove();

    const toast = document.createElement("div");
    toast.className = `toast ${type}`;
    toast.innerHTML = `
      <span>${type === "success" ? "✓" : "✕"}</span>
      <span>${message}</span>
    `;
    document.body.appendChild(toast);
    setTimeout(() => {
      toast.style.animation = "slideInRight 0.3s ease reverse forwards";
      setTimeout(() => toast.remove(), 300);
    }, 3000);
  },
  formatCurrency(amount, currency) {
    const info = this.exchangeRates[currency];
    if (!info) return amount.toLocaleString();
    return info.symbol + " " + amount.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  },
  formatDate(dateStr) {
    const date = new Date(dateStr);
    return date.toLocaleDateString("en-IN", { day: "numeric", month: "short", year: "numeric" });
  },
  formatTime(dateStr) {
    const date = new Date(dateStr);
    return date.toLocaleTimeString("en-IN", { hour: "2-digit", minute: "2-digit" });
  },
  formatRelativeTime(dateStr) {
    const now = new Date();
    const date = new Date(dateStr);
    const diff = now - date;
    const mins = Math.floor(diff / 60000);
    const hours = Math.floor(diff / 3600000);
    const days = Math.floor(diff / 86400000);
    if (mins < 1) return "Just now";
    if (mins < 60) return mins + "m ago";
    if (hours < 24) return hours + "h ago";
    if (days < 7) return days + "d ago";
    return this.formatDate(dateStr);
  },
  simulateRateFluctuation() {
    const currencies = Object.keys(this.exchangeRates);
    currencies.forEach(code => {
      if (code === "INR") return;
      const baseRate = this.exchangeRates[code].rate;
      const fluctuation = (Math.random() - 0.5) * 0.002;
      this.exchangeRates[code].rate = parseFloat((baseRate + baseRate * fluctuation).toFixed(6));
    });
  },
  // Mobile sidebar toggle
  toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    if (sidebar) {
      sidebar.classList.toggle('open');
    }
  },
};
// Initialize on load
document.addEventListener("DOMContentLoaded", () => GATE.init());
