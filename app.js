const state = {
  mode: "simple",
  documentType: "invoice",
  logoDataUrl: "",
  items: [],
  customHtml: "",
  customCss: "",
};

const templateProfiles = {
  invoice: {
    title: "Invoice",
    numberPrefix: "INV",
    status: "Pending",
    items: [
      { description: "Website maintenance plan", quantity: 1, rate: 450 },
      { description: "Cloud hosting and monitoring", quantity: 1, rate: 120 },
      { description: "Priority support hours", quantity: 3, rate: 65 },
    ],
    notes: "Thank you for your business. Please include the document number when paying.",
  },
  utility: {
    title: "Utility Bill",
    numberPrefix: "UTIL",
    status: "Due",
    items: [
      { description: "Electricity usage - 620 kWh", quantity: 620, rate: 0.22 },
      { description: "Water usage - 18 m³", quantity: 18, rate: 2.4 },
      { description: "Service and maintenance charge", quantity: 1, rate: 24 },
    ],
    notes: "This bill is based on the current meter reading and includes all service charges.",
  },
  receipt: {
    title: "Payment Receipt",
    numberPrefix: "RCT",
    status: "Paid",
    items: [
      { description: "Invoice settlement", quantity: 1, rate: 720 },
      { description: "Processing fee", quantity: 1, rate: 8 },
    ],
    notes: "Payment received successfully. Keep this receipt for your records.",
  },
  quote: {
    title: "Service Quote",
    numberPrefix: "QTE",
    status: "Valid 30 days",
    items: [
      { description: "Project discovery and planning", quantity: 1, rate: 350 },
      { description: "Custom implementation", quantity: 1, rate: 1750 },
      { description: "Training session", quantity: 2, rate: 180 },
    ],
    notes: "This quote is valid for 30 days and may change if the project scope changes.",
  },
};

const defaultCss = `
.document-page {
  min-height: 1123px;
  padding: 56px;
  font-family: Inter, Arial, sans-serif;
  color: #172033;
  background:
    linear-gradient(135deg, rgba(37, 99, 235, 0.08), transparent 280px),
    #ffffff;
}

.doc-header {
  display: flex;
  justify-content: space-between;
  gap: 28px;
  border-bottom: 4px solid {{accentColor}};
  padding-bottom: 28px;
}

.identity {
  display: flex;
  gap: 18px;
  align-items: flex-start;
}

.logo {
  width: 86px;
  height: 86px;
  object-fit: contain;
  border: 1px solid #e2e8f0;
  border-radius: 18px;
  padding: 8px;
  background: #fff;
}

.logo-placeholder {
  display: grid;
  place-items: center;
  width: 86px;
  height: 86px;
  border-radius: 18px;
  background: {{accentColor}};
  color: #fff;
  font-size: 1.7rem;
  font-weight: 900;
}

.company h2,
.document-meta h1 {
  margin: 0;
  letter-spacing: -0.04em;
}

.company p,
.document-meta p,
.parties p,
.doc-notes p {
  margin: 7px 0 0;
  color: #64748b;
  line-height: 1.55;
  white-space: pre-line;
}

.document-meta {
  text-align: right;
}

.document-meta h1 {
  color: {{accentColor}};
  font-size: 2.6rem;
  text-transform: uppercase;
}

.status-pill {
  display: inline-block;
  margin-top: 12px;
  border-radius: 999px;
  background: rgba(37, 99, 235, 0.12);
  color: {{accentColor}};
  padding: 8px 14px;
  font-weight: 800;
}

.parties,
.summary-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 22px;
  margin: 32px 0;
}

.info-box {
  border: 1px solid #e2e8f0;
  border-radius: 20px;
  padding: 20px;
  background: #f8fafc;
}

.info-box h3 {
  margin: 0 0 10px;
  color: {{accentColor}};
  font-size: 0.82rem;
  letter-spacing: 0.12em;
  text-transform: uppercase;
}

.details-table,
.items-table {
  width: 100%;
  border-collapse: collapse;
}

.details-table td {
  padding: 9px 0;
  border-bottom: 1px solid #e2e8f0;
}

.details-table td:last-child {
  text-align: right;
  font-weight: 800;
}

.items-table th {
  background: #0f172a;
  color: #fff;
  text-align: left;
  padding: 14px;
}

.items-table th:first-child {
  border-top-left-radius: 14px;
}

.items-table th:last-child {
  border-top-right-radius: 14px;
}

.items-table td {
  padding: 14px;
  border-bottom: 1px solid #e2e8f0;
}

.items-table td:not(:first-child),
.items-table th:not(:first-child) {
  text-align: right;
}

.totals {
  width: 360px;
  margin: 28px 0 0 auto;
}

.total-row {
  display: flex;
  justify-content: space-between;
  gap: 18px;
  padding: 10px 0;
  border-bottom: 1px solid #e2e8f0;
}

.grand-total {
  margin-top: 8px;
  border: 0;
  border-radius: 18px;
  background: {{accentColor}};
  color: #fff;
  padding: 18px;
  font-size: 1.25rem;
  font-weight: 900;
}

.doc-notes {
  margin-top: 34px;
  padding: 20px;
  border-left: 5px solid {{accentColor}};
  background: #f8fafc;
}

.signature-line {
  margin-top: 46px;
  display: flex;
  justify-content: space-between;
  gap: 32px;
  color: #64748b;
  font-size: 0.84rem;
}

@media print {
  .document-page {
    padding: 42px;
  }
}
`.trim();

const defaultHtml = `
<div class="document-page">
  <header class="doc-header">
    <div class="identity">
      {{logoBlock}}
      <div class="company">
        <h2>{{companyName}}</h2>
        <p>{{companyAddress}}</p>
        <p>{{country}} · {{companyEmail}} · {{companyPhone}}</p>
      </div>
    </div>
    <div class="document-meta">
      <h1>{{documentTitle}}</h1>
      <p><strong>No:</strong> {{documentNumber}}</p>
      <span class="status-pill">{{statusLabel}}</span>
    </div>
  </header>

  <section class="parties">
    <div class="info-box">
      <h3>Bill To</h3>
      <strong>{{clientName}}</strong>
      <p>{{clientAddress}}</p>
      <p>{{clientEmail}}</p>
    </div>
    <div class="info-box">
      <h3>Document Details</h3>
      <table class="details-table">
        <tbody>
          <tr><td>Issue Date</td><td>{{issueDate}}</td></tr>
          <tr><td>Due Date</td><td>{{dueDate}}</td></tr>
          <tr><td>Billing Period</td><td>{{billingPeriod}}</td></tr>
          <tr><td>Account / Meter</td><td>{{accountNumber}}</td></tr>
        </tbody>
      </table>
    </div>
  </section>

  <table class="items-table">
    <thead>
      <tr>
        <th>Description</th>
        <th>Qty</th>
        <th>Rate</th>
        <th>Amount</th>
      </tr>
    </thead>
    <tbody>
      {{lineItems}}
    </tbody>
  </table>

  <section class="totals">
    <div class="total-row"><span>Subtotal</span><strong>{{subtotal}}</strong></div>
    <div class="total-row"><span>Discount</span><strong>{{discountAmount}}</strong></div>
    <div class="total-row"><span>Tax ({{taxRate}}%)</span><strong>{{taxAmount}}</strong></div>
    <div class="total-row grand-total"><span>Total</span><strong>{{total}}</strong></div>
  </section>

  <section class="doc-notes">
    <strong>Notes & Terms</strong>
    <p>{{notes}}</p>
    <p>{{paymentTerms}}</p>
  </section>

  <footer class="signature-line">
    <span>Generated by {{companyName}}</span>
    <span>Authorized signature ____________________</span>
  </footer>
</div>
`.trim();

const fields = [
  "documentType",
  "accentColor",
  "currency",
  "companyName",
  "country",
  "companyEmail",
  "companyPhone",
  "companyAddress",
  "documentTitle",
  "documentNumber",
  "issueDate",
  "dueDate",
  "billingPeriod",
  "accountNumber",
  "clientName",
  "clientEmail",
  "clientAddress",
  "taxRate",
  "discount",
  "paymentTerms",
  "statusLabel",
  "notes",
];

const tokenNames = [
  ...fields,
  "logoBlock",
  "lineItems",
  "subtotal",
  "discountAmount",
  "taxAmount",
  "total",
];

const byId = (id) => document.getElementById(id);

function escapeHtml(value) {
  return String(value ?? "")
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#039;");
}

const UNSAFE_URL_SCHEMES = ["javascript:", "data:", "vbscript:"];

/**
 * Parses the given HTML string, strips unsafe elements and attributes,
 * and returns the result as a DocumentFragment adopted into the provided
 * target document. Using a fragment (instead of returning innerHTML) avoids
 * propagating the DOMParser taint into a subsequent innerHTML assignment.
 */
function sanitizeHtml(html, targetDocument = document) {
  const parser = new DOMParser();
  const doc = parser.parseFromString(html, "text/html");
  doc.querySelectorAll("script, iframe, object, embed").forEach((node) => node.remove());
  doc.querySelectorAll("*").forEach((node) => {
    [...node.attributes].forEach((attribute) => {
      const name = attribute.name.toLowerCase();
      const value = attribute.value.trim().toLowerCase();
      if (name.startsWith("on") || UNSAFE_URL_SCHEMES.some((scheme) => value.startsWith(scheme))) {
        node.removeAttribute(attribute.name);
      }
    });
  });
  const fragment = targetDocument.createDocumentFragment();
  [...doc.body.childNodes].forEach((node) => fragment.appendChild(targetDocument.adoptNode(node)));
  return fragment;
}

function todayOffset(days) {
  const date = new Date();
  date.setDate(date.getDate() + days);
  return date.toISOString().slice(0, 10);
}

function readForm() {
  return Object.fromEntries(fields.map((field) => [field, byId(field)?.value ?? ""]));
}

function formatMoney(amount, currency) {
  const numericAmount = Number.isFinite(amount) ? amount : 0;
  return `${currency} ${numericAmount.toLocaleString(undefined, {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  })}`;
}

function calculateTotals(data) {
  const subtotal = state.items.reduce(
    (total, item) => total + Number(item.quantity || 0) * Number(item.rate || 0),
    0,
  );
  const discount = Math.min(Number(data.discount || 0), subtotal);
  const taxable = Math.max(subtotal - discount, 0);
  const tax = taxable * (Number(data.taxRate || 0) / 100);
  const total = taxable + tax;
  return { subtotal, discount, tax, total };
}

function createLogoBlock(data) {
  if (state.logoDataUrl) {
    return `<img class="logo" alt="${escapeHtml(data.companyName)} logo" src="${state.logoDataUrl}" />`;
  }
  const initials = data.companyName
    .split(/\s+/)
    .filter(Boolean)
    .slice(0, 2)
    .map((word) => word[0])
    .join("")
    .toUpperCase();
  return `<div class="logo-placeholder">${escapeHtml(initials || "DF")}</div>`;
}

function createLineRows(data) {
  return state.items
    .map((item) => {
      const amount = Number(item.quantity || 0) * Number(item.rate || 0);
      return `
        <tr>
          <td>${escapeHtml(item.description)}</td>
          <td>${escapeHtml(item.quantity)}</td>
          <td>${formatMoney(Number(item.rate || 0), data.currency)}</td>
          <td>${formatMoney(amount, data.currency)}</td>
        </tr>
      `;
    })
    .join("");
}

function getTemplateTokens() {
  const data = readForm();
  const totals = calculateTotals(data);
  const escaped = Object.fromEntries(
    Object.entries(data).map(([key, value]) => [key, escapeHtml(value).replaceAll("\n", "<br />")]),
  );
  return {
    ...escaped,
    logoBlock: createLogoBlock(data),
    lineItems: createLineRows(data),
    subtotal: formatMoney(totals.subtotal, data.currency),
    discountAmount: formatMoney(totals.discount, data.currency),
    taxAmount: formatMoney(totals.tax, data.currency),
    total: formatMoney(totals.total, data.currency),
  };
}

function renderTemplate(template, tokens) {
  return template.replace(/\{\{\s*([a-zA-Z0-9_]+)\s*\}\}/g, (match, token) => tokens[token] ?? match);
}

function renderPreview() {
  const tokens = getTemplateTokens();
  const html = renderTemplate(state.customHtml || defaultHtml, tokens);
  const css = renderTemplate(state.customCss || defaultCss, tokens);
  const container = byId("pdfDocument");

  // Build the document using separate DOM nodes to avoid XSS from raw innerHTML assignment
  container.innerHTML = "";
  const styleEl = document.createElement("style");
  styleEl.textContent = css;
  container.appendChild(styleEl);

  const contentWrapper = document.createElement("div");
  contentWrapper.appendChild(sanitizeHtml(html));
  container.appendChild(contentWrapper);

  const title = byId("documentTitle").value || "Document";
  byId("documentStatus").textContent = `${title} ready`;
  byId("previewType").textContent = title;
  document.documentElement.style.setProperty("--accent", byId("accentColor").value);
  document.documentElement.style.setProperty("--accent-dark", byId("accentColor").value);
}

function renderLineItems() {
  byId("lineItems").innerHTML = state.items
    .map(
      (item, index) => `
        <div class="line-item" data-index="${index}">
          <label>
            Description
            <input type="text" data-item-field="description" value="${escapeHtml(item.description)}" />
          </label>
          <label>
            Qty
            <input type="number" min="0" step="0.01" data-item-field="quantity" value="${escapeHtml(item.quantity)}" />
          </label>
          <label>
            Rate
            <input type="number" min="0" step="0.01" data-item-field="rate" value="${escapeHtml(item.rate)}" />
          </label>
          <button class="remove-line" type="button" aria-label="Remove line item">×</button>
        </div>
      `,
    )
    .join("");
}

function applyDocumentType(type) {
  const profile = templateProfiles[type];
  const serial = String(Math.floor(Math.random() * 900) + 100);
  byId("documentTitle").value = profile.title;
  byId("documentNumber").value = `${profile.numberPrefix}-2026-${serial}`;
  byId("statusLabel").value = profile.status;
  byId("notes").value = profile.notes;
  state.items = profile.items.map((item) => ({ ...item }));
  renderLineItems();
  renderPreview();
}

function switchMode(mode) {
  state.mode = mode;
  document.querySelectorAll(".mode-btn").forEach((button) => {
    button.classList.toggle("active", button.dataset.mode === mode);
  });
  document.querySelectorAll("[data-view]").forEach((view) => {
    view.classList.toggle("hidden", view.dataset.view !== mode);
  });
}

function syncAdvancedEditorsFromState() {
  byId("htmlEditor").value = state.customHtml || defaultHtml;
  byId("cssEditor").value = state.customCss || defaultCss;
}

function renderTokens() {
  byId("tokenList").innerHTML = tokenNames
    .map((name) => `<button type="button" data-token="{{${name}}}">{{${name}}}</button>`)
    .join("");
}

async function downloadPdf() {
  const documentTitle = byId("documentTitle").value || "document";
  const documentNumber = byId("documentNumber").value || "draft";
  const filename = `${documentTitle}-${documentNumber}`.replace(/[^a-z0-9-_]+/gi, "-").toLowerCase();
  const element = byId("pdfDocument");
  const options = {
    margin: 0,
    filename: `${filename}.pdf`,
    image: { type: "jpeg", quality: 0.98 },
    html2canvas: { scale: 2, useCORS: true },
    jsPDF: { unit: "pt", format: "a4", orientation: "portrait" },
    pagebreak: { mode: ["avoid-all", "css", "legacy"] },
  };
  await window.html2pdf().set(options).from(element).save();
}

function setupEvents() {
  fields.forEach((field) => {
    byId(field)?.addEventListener("input", renderPreview);
  });

  byId("documentType").addEventListener("change", (event) => {
    state.documentType = event.target.value;
    applyDocumentType(event.target.value);
  });

  byId("addLineItem").addEventListener("click", () => {
    state.items.push({ description: "New service", quantity: 1, rate: 0 });
    renderLineItems();
    renderPreview();
  });

  byId("lineItems").addEventListener("input", (event) => {
    const row = event.target.closest(".line-item");
    if (!row) return;
    const index = Number(row.dataset.index);
    const field = event.target.dataset.itemField;
    state.items[index][field] = event.target.value;
    renderPreview();
  });

  byId("lineItems").addEventListener("click", (event) => {
    if (!event.target.classList.contains("remove-line")) return;
    const index = Number(event.target.closest(".line-item").dataset.index);
    state.items.splice(index, 1);
    renderLineItems();
    renderPreview();
  });

  document.querySelectorAll(".mode-btn").forEach((button) => {
    button.addEventListener("click", () => switchMode(button.dataset.mode));
  });

  byId("htmlEditor").addEventListener("input", (event) => {
    state.customHtml = event.target.value;
    renderPreview();
  });

  byId("cssEditor").addEventListener("input", (event) => {
    state.customCss = event.target.value;
    renderPreview();
  });

  byId("tokenList").addEventListener("click", async (event) => {
    const token = event.target.dataset.token;
    if (!token) return;
    await navigator.clipboard.writeText(token);
    event.target.textContent = "Copied";
    setTimeout(() => {
      event.target.textContent = token;
    }, 900);
  });

  byId("logoUpload").addEventListener("change", (event) => {
    const [file] = event.target.files;
    if (!file) return;
    const reader = new FileReader();
    reader.addEventListener("load", () => {
      state.logoDataUrl = reader.result;
      renderPreview();
    });
    reader.readAsDataURL(file);
  });

  byId("downloadPdf").addEventListener("click", () => {
    if (!window.html2pdf) {
      alert("PDF engine is still loading. Please try again in a moment.");
      return;
    }
    downloadPdf().catch(() => alert("PDF generation failed. Please try printing instead."));
  });

  byId("printDoc").addEventListener("click", () => window.print());

  byId("resetTemplate").addEventListener("click", () => {
    state.customHtml = "";
    state.customCss = "";
    syncAdvancedEditorsFromState();
    renderPreview();
  });
}

function initialize() {
  byId("issueDate").value = todayOffset(0);
  byId("dueDate").value = todayOffset(14);
  state.customHtml = defaultHtml;
  state.customCss = defaultCss;
  state.items = templateProfiles.invoice.items.map((item) => ({ ...item }));
  renderLineItems();
  renderTokens();
  syncAdvancedEditorsFromState();
  setupEvents();
  renderPreview();
}

document.addEventListener("DOMContentLoaded", initialize);
