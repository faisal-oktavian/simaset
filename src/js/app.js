import Swal from "sweetalert2";
import DataTable from "datatables.net";

import $ from "jquery";
window.$ = window.jQuery = $; // select2 membutuhkan jQuery global
import "select2";

/* ------------------------------------------------------------------ helpers */
const meta = (name) =>
  document.querySelector(`meta[name="${name}"]`)?.getAttribute("content") || "";
const baseUrl = () => meta("base-url").replace(/\/?$/, "/");
const csrf = () => ({ name: meta("csrf-name"), hash: meta("csrf-hash") });
const MODAL_LOADING_DELAY = 1000; // untuk mengatur durasi loading modal agar tidak terlalu cepat hilang (jika server cepat merespon)
window.__modalLoadingDelay = MODAL_LOADING_DELAY;
const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));
const waitForMinimumLoading = (startedAt) =>
  wait(Math.max(0, MODAL_LOADING_DELAY - (Date.now() - startedAt)));
const formatRupiah = (value) => {
  const digits = String(value ?? "").replace(/\D/g, "");
  return digits ? new Intl.NumberFormat("id-ID").format(Number(digits)) : "";
};
const numberParts = (value, precision) => {
  let raw = String(value ?? "").trim();
  const negative = raw.startsWith("-");
  raw = raw.replace(/[^\d.,]/g, "");
  if (!raw) return { integer: "", fraction: "", decimal: false, negative: false };

  let integer = raw;
  let fraction = "";
  let decimal = false;
  if (raw.includes(",")) {
    const separator = raw.lastIndexOf(",");
    integer = raw.slice(0, separator).replace(/[.,]/g, "");
    fraction = raw.slice(separator + 1).replace(/\D/g, "").slice(0, precision);
    decimal = precision > 0;
  } else if (precision > 0 && raw.includes(".")) {
    const separator = raw.lastIndexOf(".");
    const suffixLength = raw.length - separator - 1;
    if (raw.indexOf(".") === separator && suffixLength <= precision) {
      integer = raw.slice(0, separator);
      fraction = raw.slice(separator + 1).replace(/\D/g, "").slice(0, precision);
      decimal = true;
    } else {
      integer = raw.replace(/\./g, "");
    }
  }

  integer = integer.replace(/\D/g, "").replace(/^0+(?=\d)/, "") || "0";
  return { integer, fraction, decimal, negative };
};
const numberPrecision = (input) => {
  const precision = Number(input.dataset.formatNumber);
  return Number.isInteger(precision) && precision >= 0 ? precision : 2;
};
const formatNumberInput = (input) => {
  if (!(input instanceof HTMLInputElement)) return;
  const { integer, fraction, decimal, negative } = numberParts(input.value, numberPrecision(input));
  if (!integer) {
    input.value = "";
    return;
  }
  const grouped = integer.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  input.value = `${negative ? "-" : ""}${grouped}${decimal ? `,${fraction}` : ""}`;
};
const normalizeNumberInput = (input) => {
  const { integer, fraction, negative } = numberParts(input.value, numberPrecision(input));
  if (!integer) return "";
  return `${negative ? "-" : ""}${integer}${fraction ? `.${fraction}` : ""}`;
};
const formatNumberInputs = (root) => {
  root.querySelectorAll("input[data-format-number]").forEach(formatNumberInput);
};
window.formatNumberInput = formatNumberInput;
formatNumberInputs(document);

document.addEventListener("input", (event) => {
  if (event.target instanceof HTMLInputElement && event.target.matches("input[data-format-number]")) {
    formatNumberInput(event.target);
  }
});
document.addEventListener("formdata", (event) => {
  const form = event.target;
  if (!(form instanceof HTMLFormElement)) return;
  form.querySelectorAll("input[data-format-number][name]").forEach((input) => {
    event.formData.set(input.name, normalizeNumberInput(input));
  });
});
document.addEventListener("app:page-updated", () => formatNumberInputs(document));
const escapeHtml = (value) => String(value ?? "").replace(/[&<>"']/g, (character) => ({
  "&": "&amp;",
  "<": "&lt;",
  ">": "&gt;",
  '"': "&quot;",
  "'": "&#039;",
})[character]);

/* ---------------------------------------------------------------- SweetAlert */
const swalTw = {
  popup: "rounded-2xl! dark:bg-gray-900! dark:text-white/90!",
  title: "text-gray-800! dark:text-white/90!",
  htmlContainer: "text-gray-500! dark:text-gray-400!",
  confirmButton:
    "bg-brand-500 hover:bg-brand-600 shadow-theme-xs mx-1 rounded-lg px-4 py-3 text-sm font-medium text-white transition",
  denyButton:
    "bg-error-500 hover:bg-error-600 shadow-theme-xs mx-1 rounded-lg px-4 py-3 text-sm font-medium text-white transition",
  cancelButton:
    "mx-1 rounded-lg bg-white px-4 py-3 text-sm font-medium text-gray-700 ring-1 ring-gray-300 transition ring-inset hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700 dark:hover:bg-white/3",
};

const swal = Swal.mixin({ buttonsStyling: false, customClass: swalTw });
window.__showNavigationLoading = (title) =>
  swal.fire({
    title,
    allowOutsideClick: false,
    showConfirmButton: false,
    didOpen: () => swal.showLoading(),
  });
window.__closeNavigationLoading = () => swal.close();

const toast = (icon, title) =>
  swal.fire({
    toast: true,
    position: "top-end",
    icon,
    title,
    showConfirmButton: false,
    timer: 3500,
    timerProgressBar: true,
  });

const confirmDanger = ({ title, text, confirmText = "Ya, hapus" }) =>
  swal.fire({
    icon: "warning",
    title,
    text,
    showCancelButton: true,
    confirmButtonText: confirmText,
    cancelButtonText: "Batal",
    reverseButtons: true,
    focusCancel: true,
    customClass: {
      ...swalTw,
      confirmButton:
        "bg-error-500 hover:bg-error-600 shadow-theme-xs mx-1 rounded-lg px-4 py-3 text-sm font-medium text-white transition",
    },
  });

const confirmSave = (title = "Simpan data?", text = "Pastikan data yang Anda isi sudah benar.") =>
  swal.fire({
    icon: "question",
    title,
    text,
    showCancelButton: true,
    confirmButtonText: "Ya, simpan",
    cancelButtonText: "Batal",
    reverseButtons: true,
  });

/* ------------------------------------------------------------------ request */
async function post(url, formData) {
  const fd = formData || new FormData();
  const c = csrf();
  if (!fd.has(c.name)) fd.append(c.name, c.hash);

  const res = await fetch(url, {
    method: "POST",
    body: fd,
    credentials: "same-origin",
    headers: { "X-Requested-With": "XMLHttpRequest" },
  });

  if (res.status === 401) {
    window.location.href = baseUrl() + "login";
    return { res, json: { status: false } };
  }

  let json;
  try {
    json = await res.json();
  } catch (e) {
    json = {
      status: false,
      message:
        res.status === 403
          ? "Token keamanan tidak valid. Muat ulang halaman lalu coba lagi."
          : "Respon server tidak valid.",
    };
  }
  return { res, json };
}

async function deleteRecord({ url, nama, label, onLoading, onSuccess, onFinish }) {
  const answer = await confirmDanger({
    title: `Hapus ${label}?`,
    text: `Data "${nama}" akan dihapus permanen.`,
  });
  if (!answer.isConfirmed) return;

  const requestStartedAt = Date.now();
  let tableLoadingStartedAt = null;
  if (!onLoading && !onSuccess) {
    swal.fire({
      title: "Menghapus...",
      allowOutsideClick: false,
      showConfirmButton: false,
      didOpen: () => swal.showLoading(),
    });
  }

  try {
    const { json } = await post(url);
    if (json.status) {
      if (onSuccess) {
        tableLoadingStartedAt = Date.now();
        if (onLoading) onLoading();
        await onSuccess(json);
      } else {
        await waitForMinimumLoading(requestStartedAt);
        window.location.reload(); // notifikasi sukses ditampilkan dari flashdata
      }
    } else {
      if (!onFinish) swal.close();
      swal.fire({ icon: "error", title: "Gagal", text: json.message || "Data tidak dapat dihapus." });
    }
  } catch (e) {
    if (!onFinish) swal.close();
    swal.fire({ icon: "error", title: "Gagal", text: "Tidak dapat terhubung ke server." });
  } finally {
    if (tableLoadingStartedAt !== null) {
      await waitForMinimumLoading(tableLoadingStartedAt);
    }
    if (onFinish) onFinish();
  }
}

/* ------------------------------------------------- tabel: cari + pagination */
const tableState = () => ({
  query: "",
  page: 1,
  perPage: 10,
  filteredCount: 0,
  rows: [],

  initTable() {
    this.rows = Array.from(this.$root.querySelectorAll("tbody tr[data-row]"));
    this.apply();
    this.$watch("query", () => {
      this.page = 1;
      this.apply();
    });
    this.$watch("page", () => this.apply());
  },

  get totalPages() {
    return Math.max(1, Math.ceil(this.filteredCount / this.perPage));
  },
  get from() {
    return this.filteredCount === 0 ? 0 : (this.page - 1) * this.perPage + 1;
  },
  get to() {
    return Math.min(this.page * this.perPage, this.filteredCount);
  },

  apply() {
    const q = this.query.trim().toLowerCase();
    const matched = this.rows.filter((r) => !q || r.textContent.toLowerCase().includes(q));
    this.filteredCount = matched.length;

    const pages = Math.max(1, Math.ceil(matched.length / this.perPage));
    if (this.page > pages) {
      this.page = pages;
      return;
    }

    const start = (this.page - 1) * this.perPage;
    const visible = new Set(matched.slice(start, start + this.perPage));
    this.rows.forEach((r) => {
      r.hidden = !visible.has(r);
    });
  },

  prev() {
    if (this.page > 1) this.page--;
  },
  next() {
    if (this.page < this.totalPages) this.page++;
  },
});

/* ------------------------------------------------------------------ peta (Leaflet) */
// Titik tengah peta bila gedung belum punya koordinat. Ubah sesuai lokasi rumah sakit.
const MAP_DEFAULT_CENTER = [-7.25, 112.75];
const MAP_DEFAULT_ZOOM = 11;
const LEAFLET_VERSION = "1.9.4";
let leafletPromise = null;

// Leaflet dimuat dari CDN hanya saat halaman form gedung dibuka (tidak ikut bundle.js).
function loadLeaflet() {
  const base = `https://cdnjs.cloudflare.com/ajax/libs/leaflet/${LEAFLET_VERSION}`;
  const configureLeaflet = (L) => {
    L.Icon.Default.imagePath = `${base}/images/`;
    L.Icon.Default.mergeOptions({
      iconUrl: "marker-icon.png",
      iconRetinaUrl: "marker-icon-2x.png",
      shadowUrl: "marker-shadow.png",
    });
    return L;
  };

  if (window.L) return Promise.resolve(configureLeaflet(window.L));
  if (leafletPromise) return leafletPromise;

  leafletPromise = new Promise((resolve, reject) => {
    let cssLoaded = false;
    let scriptLoaded = false;
    const done = () => {
      if (!cssLoaded || !scriptLoaded) return;
      resolve(configureLeaflet(window.L));
    };
    const fail = () => {
      leafletPromise = null;
      reject(new Error("Leaflet gagal dimuat"));
    };

    const css = document.createElement("link");
    css.rel = "stylesheet";
    css.href = `${base}/leaflet.min.css`;
    css.onload = () => { cssLoaded = true; done(); };
    css.onerror = fail;
    document.head.appendChild(css);

    const script = document.createElement("script");
    script.src = `${base}/leaflet.min.js`;
    script.onload = () => { scriptLoaded = true; done(); };
    script.onerror = fail;
    document.head.appendChild(script);
  });
  return leafletPromise;
}

/* --------------------------------------------------------- Alpine components */
export function registerApp(Alpine) {
  /* ------------------------ User (DataTables + modal CRUD) */
  Alpine.data("userCrud", () => {
    let dataTable = null;

    return {
      open: false,
      saving: false,
      tableLoading: false,
      modalLoading: false,
      passwordVisible: false,
      editId: null,

      init() {
        const currentUserId = Number(this.$root.dataset.currentUser);
        dataTable = new DataTable(this.$refs.table, {
          data: [],
          columns: [
            {
              data: "nama",
              className: "px-5 py-4 sm:px-6",
              render: (data) => `<span class="text-theme-sm block font-medium text-gray-800 dark:text-white/90">${escapeHtml(data)}</span>`,
            },
            {
              data: "email",
              className: "px-5 py-4 text-theme-sm text-gray-500 dark:text-gray-400 sm:px-6",
              render: (data) => escapeHtml(data),
            },
            {
              data: "role_title",
              className: "px-5 py-4 text-theme-sm text-gray-500 dark:text-gray-400 sm:px-6",
              render: (data) => escapeHtml(data || "Tanpa role"),
            },
            {
              data: "created_at",
              className: "px-5 py-4 text-theme-sm text-gray-500 dark:text-gray-400 sm:px-6",
              render: (data) => {
                if (!data) return "-";
                const parts = String(data).slice(0, 10).split("-");
                return parts.length === 3 ? `${parts[2]}-${parts[1]}-${parts[0]}` : escapeHtml(data);
              },
            },
            {
              data: null,
              className: "px-5 py-4 sm:px-6",
              orderable: false,
              searchable: false,
              render: (_data, _type, user) => {
                const editButton = `<button type="button" data-user-action="edit" data-user-id="${Number(user.id)}" title="Edit user" aria-label="Edit user" class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-100 dark:border-gray-800 dark:text-gray-400 dark:hover:bg-white/5"><svg class="stroke-current" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M16.862 3.487a2.25 2.25 0 1 1 3.182 3.182L7.5 19.213 3 21l1.787-4.5L16.862 3.487Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>`;
                const canDelete = Number(user.id) !== 1 && Number(user.id) !== currentUserId && user.role_name !== "administrator";
                const deleteButton = canDelete ? `<button type="button" data-user-action="delete" data-user-id="${Number(user.id)}" title="Hapus user" aria-label="Hapus user" class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-error-500 hover:bg-error-50 dark:border-gray-800 dark:hover:bg-error-500/15"><svg class="stroke-current" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 7h12M9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7m2 0-.7 11a2 2 0 0 1-2 1.9H9.7a2 2 0 0 1-2-1.9L7 7m3 4v5m4-5v5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>` : "";
                return `<div class="flex items-center gap-2">${editButton}${deleteButton}</div>`;
              },
            },
          ],
          order: [[0, "asc"]],
          pageLength: 10,
          lengthMenu: [10, 25, 50],
          language: {
            emptyTable: "Belum ada user.",
            info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ user",
            infoEmpty: "Tidak ada user",
            infoFiltered: "(disaring dari _MAX_ user)",
            lengthMenu: "Tampilkan _MENU_ user",
            loadingRecords: "Memuat user...",
            paginate: { first: "Pertama", last: "Terakhir", next: "Berikutnya", previous: "Sebelumnya" },
            search: "Cari:",
            zeroRecords: "User tidak ditemukan.",
          },
        });
        this.tableLoading = true;
        this.refreshTable()
          .catch(() => toast("error", "Gagal memuat data user."))
          .finally(() => { this.tableLoading = false; });
      },

      async refreshTable() {
        const response = await fetch(`${baseUrl()}user/table`, {
          credentials: "same-origin",
          headers: { "X-Requested-With": "XMLHttpRequest" },
        });
        if (response.status === 401) {
          window.location.href = `${baseUrl()}login`;
          return;
        }
        const json = await response.json();
        if (!response.ok || !json.status) throw new Error(json.message || "Gagal memuat user.");
        dataTable.clear().rows.add(json.data).draw(false);
      },

      async openCreate() {
        if (this.modalLoading) return;
        const startedAt = Date.now();
        this.modalLoading = true;
        swal.fire({ title: "Menyiapkan form...", allowOutsideClick: false, showConfirmButton: false, didOpen: () => swal.showLoading() });
        await waitForMinimumLoading(startedAt);
        this.resetForm();
        swal.close();
        this.modalLoading = false;
        this.open = true;
      },

      async openEdit(id) {
        if (this.modalLoading) return;
        const startedAt = Date.now();
        this.modalLoading = true;
        swal.fire({ title: "Memuat data...", allowOutsideClick: false, showConfirmButton: false, didOpen: () => swal.showLoading() });
        try {
          const request = fetch(`${baseUrl()}user/get/${id}`, {
            credentials: "same-origin",
            headers: { "X-Requested-With": "XMLHttpRequest" },
          }).then((response) => ({ response }), (error) => ({ error }));
          const [{ response, error }] = await Promise.all([request, waitForMinimumLoading(startedAt)]);
          if (error) throw error;
          if (response.status === 401) {
            window.location.href = `${baseUrl()}login`;
            return;
          }
          const json = await response.json();
          swal.close();
          if (!json.status) {
            toast("error", json.message || "Data user tidak ditemukan.");
            return;
          }
          this.resetForm();
          this.editId = Number(id);
          this.$refs.form.elements.nama.value = json.data.nama || "";
          this.$refs.form.elements.email.value = json.data.email || "";
          this.open = true;
        } catch (_error) {
          swal.close();
          toast("error", "Tidak dapat memuat data user.");
        } finally {
          this.modalLoading = false;
        }
      },

      handleTableClick(event) {
        const button = event.target.closest("[data-user-action]");
        if (!button) return;
        const id = Number(button.dataset.userId);
        if (button.dataset.userAction === "edit") this.openEdit(id);
        if (button.dataset.userAction === "delete") this.remove(id);
      },

      resetForm() {
        this.$refs.form.reset();
        this.clearErrors();
        this.editId = null;
        this.passwordVisible = false;
      },

      close() {
        this.open = false;
      },

      togglePassword() {
        this.passwordVisible = !this.passwordVisible;
      },

      clearErrors() {
        this.$refs.form.querySelectorAll("[data-error-for]").forEach((element) => { element.textContent = ""; });
        this.$refs.form.querySelectorAll(".border-error-500\\!").forEach((element) => {
          element.classList.remove("border-error-500!", "dark:border-error-500!");
        });
      },

      showErrors(errors) {
        Object.entries(errors).forEach(([name, message]) => {
          const placeholder = this.$refs.form.querySelector(`[data-error-for="${name}"]`);
          if (placeholder) placeholder.textContent = message;
          const input = this.$refs.form.elements[name];
          if (input) input.classList.add("border-error-500!", "dark:border-error-500!");
        });
      },

      async submit() {
        this.clearErrors();
        this.saving = true;
        let refreshStartedAt = null;
        try {
          const url = this.editId ? `${baseUrl()}user/update/${this.editId}` : `${baseUrl()}user/store`;
          const { res, json } = await post(url, new FormData(this.$refs.form));
          if (!json.status) {
            if (json.errors) this.showErrors(json.errors);
            toast("error", json.message || `Gagal menyimpan user (${res.status}).`);
            return;
          }

          this.open = false;
          refreshStartedAt = Date.now();
          this.tableLoading = true;
          try {
            await this.refreshTable();
            toast("success", json.message || "Data user berhasil disimpan.");
          } catch (_error) {
            toast("warning", "Data tersimpan, tetapi tabel gagal diperbarui.");
          }
        } catch (_error) {
          toast("error", "Tidak dapat terhubung ke server.");
        } finally {
          if (refreshStartedAt !== null) await waitForMinimumLoading(refreshStartedAt);
          this.saving = false;
          this.tableLoading = false;
        }
      },

      remove(id) {
        const user = dataTable.row((_index, row) => Number(row.id) === Number(id)).data();
        if (!user) return;
        return deleteRecord({
          url: `${baseUrl()}user/delete/${id}`,
          nama: user.nama,
          label: "user",
          onLoading: () => { this.tableLoading = true; },
          onSuccess: async (json) => {
            try {
              await this.refreshTable();
              toast("success", json.message || "User berhasil dihapus.");
            } catch (_error) {
              toast("warning", "User terhapus, tetapi tabel gagal diperbarui.");
            }
          },
          onFinish: () => { this.tableLoading = false; },
        });
      },
    };
  });

  /* ------------------------ Master Karyawan (CRUD memakai popup modal) */
  Alpine.data("karyawanCrud", () =>
    Object.assign(tableState(), {
      open: false,
      saving: false,
      tableLoading: false,
      modalLoading: false,
      passwordVisible: false,
      editId: null,
      level: 5,
      fotoUrl: "",

      init() {
        this.initTable();
      },

      async openCreate() {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Menyiapkan form...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        await waitForMinimumLoading(loadingStartedAt);
        this.resetForm();
        swal.close();
        this.modalLoading = false;
        this.open = true;
      },

      async openEdit(id) {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Memuat data...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        try {
          const request = fetch(`${baseUrl()}karyawan/get/${id}`, {
              credentials: "same-origin",
              headers: { "X-Requested-With": "XMLHttpRequest" },
            }).then(
              (res) => ({ res }),
              (error) => ({ error }),
            );
          const [{ res, error }] = await Promise.all([
            request,
            waitForMinimumLoading(loadingStartedAt),
          ]);
          if (error) throw error;
          if (res.status === 401) {
            window.location.href = baseUrl() + "login";
            return;
          }
          const json = await res.json();
          swal.close();
          if (!json.status) {
            toast("error", json.message || "Data tidak ditemukan.");
            return;
          }
          this.resetForm();
          this.editId = id;
          this.fill(json.data);
          this.open = true;
        } catch (e) {
          swal.close();
          toast("error", "Tidak dapat memuat data.");
        } finally {
          this.modalLoading = false;
        }
      },

      async refreshTable() {
        const res = await fetch(`${baseUrl()}karyawan/table`, {
          credentials: "same-origin",
          headers: { "X-Requested-With": "XMLHttpRequest" },
        });
        if (!res.ok) throw new Error("Gagal memuat ulang tabel.");

        const tbody = this.$root.querySelector("tbody");
        tbody.innerHTML = await res.text();
        this.rows = Array.from(tbody.querySelectorAll("tr[data-row]"));
        this.apply();
      },

      close() {
        this.open = false;
      },

      resetForm() {
        this.$refs.form.reset();
        this.clearErrors();
        this.editId = null;
        this.level = 5;
        this.fotoUrl = "";
        this.passwordVisible = false;
      },

      formatGaji(event) {
        event.target.value = formatRupiah(event.target.value);
      },

      togglePassword() {
        this.passwordVisible = !this.passwordVisible;
      },

      fill(d) {
        const f = this.$refs.form;
        [
          "kode", "nama", "email", "telepon", "website", "gaji", "tgl_lahir",
          "jam_masuk", "tgl_bergabung", "warna", "departemen", "alamat",
        ].forEach((name) => {
          if (f.elements[name]) {
            f.elements[name].value = name === "gaji" ? formatRupiah(d[name]) : d[name] ?? "";
          }
        });

        this.level = parseInt(d.level_skill, 10) || 5;

        f.querySelectorAll('input[name="jenis_kelamin"]').forEach((r) => {
          r.checked = r.value === d.jenis_kelamin;
        });
        f.querySelectorAll('input[name="skills[]"]').forEach((c) => {
          c.checked = (d.skills || []).includes(c.value);
        });
        f.querySelectorAll('input[name="bahasa[]"]').forEach((checkbox) => {
          checkbox.checked = (d.bahasa || []).includes(checkbox.value);
        });

        f.elements["aktif"].checked = String(d.aktif) === "1";
        f.elements["setuju"].checked = true; // data lama sudah pernah disetujui
        this.fotoUrl = d.foto_url || "";
      },

      previewFoto(e) {
        const file = e.target.files && e.target.files[0];
        this.fotoUrl = file ? URL.createObjectURL(file) : "";
      },

      clearErrors() {
        this.$refs.form.querySelectorAll("[data-error-for]").forEach((p) => (p.textContent = ""));
        this.$refs.form.querySelectorAll(".border-error-500\\!").forEach((el) => {
          el.classList.remove("border-error-500!", "dark:border-error-500!");
        });
      },

      showErrors(errors) {
        Object.entries(errors).forEach(([name, msg]) => {
          const p = this.$refs.form.querySelector(`[data-error-for="${name}"]`);
          if (p) {
            p.textContent = msg;
          }
          this.$refs.form.querySelectorAll(`[name="${name}"]`).forEach((el) => {
            if (el.type !== "checkbox" && el.type !== "radio") {
              el.classList.add("border-error-500!", "dark:border-error-500!");
            }
          });
        });
      },

      async submit() {
        this.clearErrors();
        let tableLoadingStartedAt = null;
        this.saving = true;
        try {
          const url = this.editId
            ? `${baseUrl()}karyawan/update/${this.editId}`
            : `${baseUrl()}karyawan/store`;
          const formData = new FormData(this.$refs.form);
          formData.set("gaji", String(formData.get("gaji") || "").replace(/\D/g, ""));
          const { res, json } = await post(url, formData);

          if (json.status) {
            this.open = false;
            tableLoadingStartedAt = Date.now();
            this.tableLoading = true;
            try {
              await this.refreshTable();
              toast("success", json.message || "Data karyawan berhasil disimpan.");
            } catch (e) {
              toast("warning", "Data tersimpan, tetapi tabel gagal diperbarui.");
            }
          } else {
            if (json.errors) this.showErrors(json.errors);
            toast("error", json.message || `Gagal menyimpan data (${res.status}).`);
          }
        } catch (e) {
          toast("error", "Tidak dapat terhubung ke server.");
        } finally {
          if (tableLoadingStartedAt !== null) {
            await waitForMinimumLoading(tableLoadingStartedAt);
          }
          this.saving = false;
          this.tableLoading = false;
        }
      },

      remove(id, nama) {
        return deleteRecord({
          url: `${baseUrl()}karyawan/delete/${id}`,
          nama,
          label: "karyawan",
          onLoading: () => { this.tableLoading = true; },
          onSuccess: async (json) => {
            try {
              await this.refreshTable();
              toast("success", json.message || "Data karyawan berhasil dihapus.");
            } catch (e) {
              toast("warning", "Data terhapus, tetapi tabel gagal diperbarui.");
            }
          },
          onFinish: () => { this.tableLoading = false; },
        });
      },
    }),
  );

  /* ------------------------ Master User (CRUD memakai popup modal, salinan Karyawan) */
  Alpine.data("masterUserCrud", () =>
    Object.assign(tableState(), {
      open: false,
      saving: false,
      tableLoading: false,
      modalLoading: false,
      passwordVisible: false,
      editId: null,

      init() {
        this.initTable();
      },

      async openCreate() {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Menyiapkan form...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        await waitForMinimumLoading(loadingStartedAt);
        this.resetForm();
        swal.close();
        this.modalLoading = false;
        this.open = true;
      },

      async openEdit(id) {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Memuat data...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        try {
          const request = fetch(`${baseUrl()}user/get/${id}`, {
              credentials: "same-origin",
              headers: { "X-Requested-With": "XMLHttpRequest" },
            }).then(
              (res) => ({ res }),
              (error) => ({ error }),
            );
          const [{ res, error }] = await Promise.all([
            request,
            waitForMinimumLoading(loadingStartedAt),
          ]);
          if (error) throw error;
          if (res.status === 401) {
            window.location.href = baseUrl() + "login";
            return;
          }
          const json = await res.json();
          swal.close();
          if (!json.status) {
            toast("error", json.message || "Data tidak ditemukan.");
            return;
          }
          this.resetForm();
          this.editId = id;
          this.fill(json.data);
          this.open = true;
        } catch (e) {
          swal.close();
          toast("error", "Tidak dapat memuat data.");
        } finally {
          this.modalLoading = false;
        }
      },

      async refreshTable() {
        const res = await fetch(`${baseUrl()}user/table`, {
          credentials: "same-origin",
          headers: { "X-Requested-With": "XMLHttpRequest" },
        });
        if (!res.ok) throw new Error("Gagal memuat ulang tabel.");

        const tbody = this.$root.querySelector("tbody");
        tbody.innerHTML = await res.text();
        this.rows = Array.from(tbody.querySelectorAll("tr[data-row]"));
        this.apply();
      },

      close() {
        this.open = false;
      },

      resetForm() {
        this.$refs.form.reset();
        this.clearErrors();
        this.editId = null;
        this.passwordVisible = false;
      },

      togglePassword() {
        this.passwordVisible = !this.passwordVisible;
      },

      fill(d) {
        const f = this.$refs.form;
        ["nama", "email", "idrole"].forEach((name) => {
          if (f.elements[name]) f.elements[name].value = d[name] ?? "";
        });
        f.elements["password"].value = ""; // password lama tidak pernah ditampilkan
      },

      clearErrors() {
        this.$refs.form.querySelectorAll("[data-error-for]").forEach((p) => (p.textContent = ""));
        this.$refs.form.querySelectorAll(".border-error-500\\!").forEach((el) => {
          el.classList.remove("border-error-500!", "dark:border-error-500!");
        });
      },

      showErrors(errors) {
        Object.entries(errors).forEach(([name, msg]) => {
          const p = this.$refs.form.querySelector(`[data-error-for="${name}"]`);
          if (p) {
            p.textContent = msg;
          }
          this.$refs.form.querySelectorAll(`[name="${name}"]`).forEach((el) => {
            if (el.type !== "checkbox" && el.type !== "radio") {
              el.classList.add("border-error-500!", "dark:border-error-500!");
            }
          });
        });
      },

      async submit() {
        this.clearErrors();
        let tableLoadingStartedAt = null;
        this.saving = true;
        try {
          const url = this.editId
            ? `${baseUrl()}user/update/${this.editId}`
            : `${baseUrl()}user/store`;
          const formData = new FormData(this.$refs.form);
          const { res, json } = await post(url, formData);

          if (json.status) {
            this.open = false;
            tableLoadingStartedAt = Date.now();
            this.tableLoading = true;
            try {
              await this.refreshTable();
              toast("success", json.message || "Data user berhasil disimpan.");
            } catch (e) {
              toast("warning", "Data tersimpan, tetapi tabel gagal diperbarui.");
            }
          } else {
            if (json.errors) this.showErrors(json.errors);
            toast("error", json.message || `Gagal menyimpan data (${res.status}).`);
          }
        } catch (e) {
          toast("error", "Tidak dapat terhubung ke server.");
        } finally {
          if (tableLoadingStartedAt !== null) {
            await waitForMinimumLoading(tableLoadingStartedAt);
          }
          this.saving = false;
          this.tableLoading = false;
        }
      },

      remove(id, nama) {
        return deleteRecord({
          url: `${baseUrl()}user/delete/${id}`,
          nama,
          label: "user",
          onLoading: () => { this.tableLoading = true; },
          onSuccess: async (json) => {
            try {
              await this.refreshTable();
              toast("success", json.message || "Data user berhasil dihapus.");
            } catch (e) {
              toast("warning", "Data terhapus, tetapi tabel gagal diperbarui.");
            }
          },
          onFinish: () => { this.tableLoading = false; },
        });
      },
    }),
  );

  /* ------------------------ Master Sumber Perolehan Aset (CRUD memakai popup modal, salinan Karyawan) */
  Alpine.data("masterAcquisitionSourceCrud", () =>
    Object.assign(tableState(), {
      open: false,
      saving: false,
      tableLoading: false,
      modalLoading: false,
      passwordVisible: false,
      editId: null,

      init() {
        this.initTable();
      },

      async openCreate() {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Menyiapkan form...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        await waitForMinimumLoading(loadingStartedAt);
        this.resetForm();
        swal.close();
        this.modalLoading = false;
        this.open = true;
      },

      async openEdit(id) {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Memuat data...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        try {
          const request = fetch(`${baseUrl()}master_acquisition_source/get/${id}`, {
              credentials: "same-origin",
              headers: { "X-Requested-With": "XMLHttpRequest" },
            }).then(
              (res) => ({ res }),
              (error) => ({ error }),
            );
          const [{ res, error }] = await Promise.all([
            request,
            waitForMinimumLoading(loadingStartedAt),
          ]);
          if (error) throw error;
          if (res.status === 401) {
            window.location.href = baseUrl() + "login";
            return;
          }
          const json = await res.json();
          swal.close();
          if (!json.status) {
            toast("error", json.message || "Data tidak ditemukan.");
            return;
          }
          this.resetForm();
          this.editId = id;
          this.fill(json.data);
          this.open = true;
        } catch (e) {
          swal.close();
          toast("error", "Tidak dapat memuat data.");
        } finally {
          this.modalLoading = false;
        }
      },

      async refreshTable() {
        const res = await fetch(`${baseUrl()}master_acquisition_source/table`, {
          credentials: "same-origin",
          headers: { "X-Requested-With": "XMLHttpRequest" },
        });
        if (!res.ok) throw new Error("Gagal memuat ulang tabel.");

        const tbody = this.$root.querySelector("tbody");
        tbody.innerHTML = await res.text();
        this.rows = Array.from(tbody.querySelectorAll("tr[data-row]"));
        this.apply();
      },

      close() {
        this.open = false;
      },

      resetForm() {
        this.$refs.form.reset();
        this.clearErrors();
        this.editId = null;
        this.passwordVisible = false;
      },

      togglePassword() {
        this.passwordVisible = !this.passwordVisible;
      },

      fill(d) {
        const f = this.$refs.form;

        f.elements["source_name"].value = String(d.source_name || "");
        f.elements["description_source"].value = String(d.description_source || "");
        f.elements["is_active"].checked = String(d.is_active) === "1";
      },

      clearErrors() {
        this.$refs.form.querySelectorAll("[data-error-for]").forEach((p) => (p.textContent = ""));
        this.$refs.form.querySelectorAll(".border-error-500\\!").forEach((el) => {
          el.classList.remove("border-error-500!", "dark:border-error-500!");
        });
      },

      showErrors(errors) {
        Object.entries(errors).forEach(([name, msg]) => {
          const p = this.$refs.form.querySelector(`[data-error-for="${name}"]`);
          if (p) {
            p.textContent = msg;
          }
          this.$refs.form.querySelectorAll(`[name="${name}"]`).forEach((el) => {
            if (el.type !== "checkbox" && el.type !== "radio") {
              el.classList.add("border-error-500!", "dark:border-error-500!");
            }
          });
        });
      },

      async submit() {
        this.clearErrors();
        let tableLoadingStartedAt = null;
        this.saving = true;
        try {
          const url = this.editId
            ? `${baseUrl()}master_acquisition_source/update/${this.editId}`
            : `${baseUrl()}master_acquisition_source/store`;
          const formData = new FormData(this.$refs.form);
          const { res, json } = await post(url, formData);

          if (json.status) {
            this.open = false;
            tableLoadingStartedAt = Date.now();
            this.tableLoading = true;
            try {
              await this.refreshTable();
              toast("success", json.message || "Data sumber perolehan aset berhasil disimpan.");
            } catch (e) {
              toast("warning", "Data tersimpan, tetapi tabel gagal diperbarui.");
            }
          } else {
            if (json.errors) this.showErrors(json.errors);
            toast("error", json.message || `Gagal menyimpan data (${res.status}).`);
          }
        } catch (e) {
          toast("error", "Tidak dapat terhubung ke server.");
        } finally {
          if (tableLoadingStartedAt !== null) {
            await waitForMinimumLoading(tableLoadingStartedAt);
          }
          this.saving = false;
          this.tableLoading = false;
        }
      },

      remove(id, nama) {
        return deleteRecord({
          url: `${baseUrl()}master_acquisition_source/delete/${id}`,
          nama,
          label: "master sumber perolehan aset",
          onLoading: () => { this.tableLoading = true; },
          onSuccess: async (json) => {
            try {
              await this.refreshTable();
              toast("success", json.message || "Data sumber perolehan aset berhasil dihapus.");
            } catch (e) {
              toast("warning", "Data terhapus, tetapi tabel gagal diperbarui.");
            }
          },
          onFinish: () => { this.tableLoading = false; },
        });
      },
    }),
  );

  /* ------------------------ Master Sumber Dana (CRUD memakai popup modal, salinan Karyawan) */
  Alpine.data("masterFundingSourceCrud", () =>
    Object.assign(tableState(), {
      open: false,
      saving: false,
      tableLoading: false,
      modalLoading: false,
      passwordVisible: false,
      editId: null,

      init() {
        this.initTable();
      },

      async openCreate() {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Menyiapkan form...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        await waitForMinimumLoading(loadingStartedAt);
        this.resetForm();
        swal.close();
        this.modalLoading = false;
        this.open = true;
      },

      async openEdit(id) {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Memuat data...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        try {
          const request = fetch(`${baseUrl()}master_funding_source/get/${id}`, {
              credentials: "same-origin",
              headers: { "X-Requested-With": "XMLHttpRequest" },
            }).then(
              (res) => ({ res }),
              (error) => ({ error }),
            );
          const [{ res, error }] = await Promise.all([
            request,
            waitForMinimumLoading(loadingStartedAt),
          ]);
          if (error) throw error;
          if (res.status === 401) {
            window.location.href = baseUrl() + "login";
            return;
          }
          const json = await res.json();
          swal.close();
          if (!json.status) {
            toast("error", json.message || "Data tidak ditemukan.");
            return;
          }
          this.resetForm();
          this.editId = id;
          this.fill(json.data);
          this.open = true;
        } catch (e) {
          swal.close();
          toast("error", "Tidak dapat memuat data.");
        } finally {
          this.modalLoading = false;
        }
      },

      async refreshTable() {
        const res = await fetch(`${baseUrl()}master_funding_source/table`, {
          credentials: "same-origin",
          headers: { "X-Requested-With": "XMLHttpRequest" },
        });
        if (!res.ok) throw new Error("Gagal memuat ulang tabel.");

        const tbody = this.$root.querySelector("tbody");
        tbody.innerHTML = await res.text();
        this.rows = Array.from(tbody.querySelectorAll("tr[data-row]"));
        this.apply();
      },

      close() {
        this.open = false;
      },

      resetForm() {
        this.$refs.form.reset();
        this.clearErrors();
        this.editId = null;
        this.passwordVisible = false;
      },

      togglePassword() {
        this.passwordVisible = !this.passwordVisible;
      },

      fill(d) {
        const f = this.$refs.form;

        f.elements["funding_name"].value = String(d.funding_name || "");
        f.elements["description_funding"].value = String(d.description_funding || "");
        f.elements["is_active"].checked = String(d.is_active) === "1";
      },

      clearErrors() {
        this.$refs.form.querySelectorAll("[data-error-for]").forEach((p) => (p.textContent = ""));
        this.$refs.form.querySelectorAll(".border-error-500\\!").forEach((el) => {
          el.classList.remove("border-error-500!", "dark:border-error-500!");
        });
      },

      showErrors(errors) {
        Object.entries(errors).forEach(([name, msg]) => {
          const p = this.$refs.form.querySelector(`[data-error-for="${name}"]`);
          if (p) {
            p.textContent = msg;
          }
          this.$refs.form.querySelectorAll(`[name="${name}"]`).forEach((el) => {
            if (el.type !== "checkbox" && el.type !== "radio") {
              el.classList.add("border-error-500!", "dark:border-error-500!");
            }
          });
        });
      },

      async submit() {
        this.clearErrors();
        let tableLoadingStartedAt = null;
        this.saving = true;
        try {
          const url = this.editId
            ? `${baseUrl()}master_funding_source/update/${this.editId}`
            : `${baseUrl()}master_funding_source/store`;
          const formData = new FormData(this.$refs.form);
          const { res, json } = await post(url, formData);

          if (json.status) {
            this.open = false;
            tableLoadingStartedAt = Date.now();
            this.tableLoading = true;
            try {
              await this.refreshTable();
              toast("success", json.message || "Data sumber perolehan aset berhasil disimpan.");
            } catch (e) {
              toast("warning", "Data tersimpan, tetapi tabel gagal diperbarui.");
            }
          } else {
            if (json.errors) this.showErrors(json.errors);
            toast("error", json.message || `Gagal menyimpan data (${res.status}).`);
          }
        } catch (e) {
          toast("error", "Tidak dapat terhubung ke server.");
        } finally {
          if (tableLoadingStartedAt !== null) {
            await waitForMinimumLoading(tableLoadingStartedAt);
          }
          this.saving = false;
          this.tableLoading = false;
        }
      },

      remove(id, nama) {
        return deleteRecord({
          url: `${baseUrl()}master_funding_source/delete/${id}`,
          nama,
          label: "master sumber dana",
          onLoading: () => { this.tableLoading = true; },
          onSuccess: async (json) => {
            try {
              await this.refreshTable();
              toast("success", json.message || "Data sumber dana berhasil dihapus.");
            } catch (e) {
              toast("warning", "Data terhapus, tetapi tabel gagal diperbarui.");
            }
          },
          onFinish: () => { this.tableLoading = false; },
        });
      },
    }),
  );

  /* ------------------------ Master Kelompok Aset (CRUD memakai popup modal, salinan Karyawan) */
  Alpine.data("masterCategoryProductCrud", () =>
    Object.assign(tableState(), {
      open: false,
      saving: false,
      tableLoading: false,
      modalLoading: false,
      passwordVisible: false,
      editId: null,

      init() {
        this.initTable();
      },

      async openCreate() {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Menyiapkan form...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        await waitForMinimumLoading(loadingStartedAt);
        this.resetForm();
        swal.close();
        this.modalLoading = false;
        this.open = true;
      },

      async openEdit(id) {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Memuat data...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        try {
          const request = fetch(`${baseUrl()}master_category_product/get/${id}`, {
              credentials: "same-origin",
              headers: { "X-Requested-With": "XMLHttpRequest" },
            }).then(
              (res) => ({ res }),
              (error) => ({ error }),
            );
          const [{ res, error }] = await Promise.all([
            request,
            waitForMinimumLoading(loadingStartedAt),
          ]);
          if (error) throw error;
          if (res.status === 401) {
            window.location.href = baseUrl() + "login";
            return;
          }
          const json = await res.json();
          swal.close();
          if (!json.status) {
            toast("error", json.message || "Data tidak ditemukan.");
            return;
          }
          this.resetForm();
          this.editId = id;
          this.fill(json.data);
          this.open = true;
        } catch (e) {
          swal.close();
          toast("error", "Tidak dapat memuat data.");
        } finally {
          this.modalLoading = false;
        }
      },

      async refreshTable() {
        const res = await fetch(`${baseUrl()}master_category_product/table`, {
          credentials: "same-origin",
          headers: { "X-Requested-With": "XMLHttpRequest" },
        });
        if (!res.ok) throw new Error("Gagal memuat ulang tabel.");

        const tbody = this.$root.querySelector("tbody");
        tbody.innerHTML = await res.text();
        this.rows = Array.from(tbody.querySelectorAll("tr[data-row]"));
        this.apply();
      },

      close() {
        this.open = false;
      },

      resetForm() {
        this.$refs.form.reset();
        this.clearErrors();
        this.editId = null;
        this.passwordVisible = false;
      },

      togglePassword() {
        this.passwordVisible = !this.passwordVisible;
      },

      fill(d) {
        const f = this.$refs.form;

        f.elements["category_name"].value = String(d.category_name || "");
        f.elements["description_category"].value = String(d.description_category || "");
        f.elements["is_active"].checked = String(d.is_active) === "1";
      },

      clearErrors() {
        this.$refs.form.querySelectorAll("[data-error-for]").forEach((p) => (p.textContent = ""));
        this.$refs.form.querySelectorAll(".border-error-500\\!").forEach((el) => {
          el.classList.remove("border-error-500!", "dark:border-error-500!");
        });
      },

      showErrors(errors) {
        Object.entries(errors).forEach(([name, msg]) => {
          const p = this.$refs.form.querySelector(`[data-error-for="${name}"]`);
          if (p) {
            p.textContent = msg;
          }
          this.$refs.form.querySelectorAll(`[name="${name}"]`).forEach((el) => {
            if (el.type !== "checkbox" && el.type !== "radio") {
              el.classList.add("border-error-500!", "dark:border-error-500!");
            }
          });
        });
      },

      async submit() {
        this.clearErrors();
        let tableLoadingStartedAt = null;
        this.saving = true;
        try {
          const url = this.editId
            ? `${baseUrl()}master_category_product/update/${this.editId}`
            : `${baseUrl()}master_category_product/store`;
          const formData = new FormData(this.$refs.form);
          const { res, json } = await post(url, formData);

          if (json.status) {
            this.open = false;
            tableLoadingStartedAt = Date.now();
            this.tableLoading = true;
            try {
              await this.refreshTable();
              toast("success", json.message || "Data kelompok aset berhasil disimpan.");
            } catch (e) {
              toast("warning", "Data tersimpan, tetapi tabel gagal diperbarui.");
            }
          } else {
            if (json.errors) this.showErrors(json.errors);
            toast("error", json.message || `Gagal menyimpan data (${res.status}).`);
          }
        } catch (e) {
          toast("error", "Tidak dapat terhubung ke server.");
        } finally {
          if (tableLoadingStartedAt !== null) {
            await waitForMinimumLoading(tableLoadingStartedAt);
          }
          this.saving = false;
          this.tableLoading = false;
        }
      },

      remove(id, nama) {
        return deleteRecord({
          url: `${baseUrl()}master_category_product/delete/${id}`,
          nama,
          label: "master kelompok aset",
          onLoading: () => { this.tableLoading = true; },
          onSuccess: async (json) => {
            try {
              await this.refreshTable();
              toast("success", json.message || "Data kelompok aset berhasil dihapus.");
            } catch (e) {
              toast("warning", "Data terhapus, tetapi tabel gagal diperbarui.");
            }
          },
          onFinish: () => { this.tableLoading = false; },
        });
      },
    }),
  );

  /* ------------------------ Master KIB (CRUD memakai popup modal, salinan Karyawan) */
  Alpine.data("masterKibCrud", () =>
    Object.assign(tableState(), {
      open: false,
      saving: false,
      tableLoading: false,
      modalLoading: false,
      passwordVisible: false,
      editId: null,

      init() {
        this.initTable();
      },

      async openCreate() {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Menyiapkan form...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        await waitForMinimumLoading(loadingStartedAt);
        this.resetForm();
        swal.close();
        this.modalLoading = false;
        this.open = true;
      },

      async openEdit(id) {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Memuat data...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        try {
          const request = fetch(`${baseUrl()}master_kib/get/${id}`, {
              credentials: "same-origin",
              headers: { "X-Requested-With": "XMLHttpRequest" },
            }).then(
              (res) => ({ res }),
              (error) => ({ error }),
            );
          const [{ res, error }] = await Promise.all([
            request,
            waitForMinimumLoading(loadingStartedAt),
          ]);
          if (error) throw error;
          if (res.status === 401) {
            window.location.href = baseUrl() + "login";
            return;
          }
          const json = await res.json();
          swal.close();
          if (!json.status) {
            toast("error", json.message || "Data tidak ditemukan.");
            return;
          }
          this.resetForm();
          this.editId = id;
          this.fill(json.data);
          this.open = true;
        } catch (e) {
          swal.close();
          toast("error", "Tidak dapat memuat data.");
        } finally {
          this.modalLoading = false;
        }
      },

      async refreshTable() {
        const res = await fetch(`${baseUrl()}master_kib/table`, {
          credentials: "same-origin",
          headers: { "X-Requested-With": "XMLHttpRequest" },
        });
        if (!res.ok) throw new Error("Gagal memuat ulang tabel.");

        const tbody = this.$root.querySelector("tbody");
        tbody.innerHTML = await res.text();
        this.rows = Array.from(tbody.querySelectorAll("tr[data-row]"));
        this.apply();
      },

      close() {
        this.open = false;
      },

      resetForm() {
        this.$refs.form.reset();
        this.clearErrors();
        this.editId = null;
        this.passwordVisible = false;
      },

      togglePassword() {
        this.passwordVisible = !this.passwordVisible;
      },

      fill(d) {
        const f = this.$refs.form;

        f.elements["kib_code"].value = String(d.kib_code || "");
        f.elements["kib_name"].value = String(d.kib_name || "");
        f.elements["description_kib"].value = String(d.description_kib || "");
        f.elements["is_active"].checked = String(d.is_active) === "1";
      },

      clearErrors() {
        this.$refs.form.querySelectorAll("[data-error-for]").forEach((p) => (p.textContent = ""));
        this.$refs.form.querySelectorAll(".border-error-500\\!").forEach((el) => {
          el.classList.remove("border-error-500!", "dark:border-error-500!");
        });
      },

      showErrors(errors) {
        Object.entries(errors).forEach(([name, msg]) => {
          const p = this.$refs.form.querySelector(`[data-error-for="${name}"]`);
          if (p) {
            p.textContent = msg;
          }
          this.$refs.form.querySelectorAll(`[name="${name}"]`).forEach((el) => {
            if (el.type !== "checkbox" && el.type !== "radio") {
              el.classList.add("border-error-500!", "dark:border-error-500!");
            }
          });
        });
      },

      async submit() {
        this.clearErrors();
        let tableLoadingStartedAt = null;
        this.saving = true;
        try {
          const url = this.editId
            ? `${baseUrl()}master_kib/update/${this.editId}`
            : `${baseUrl()}master_kib/store`;
          const formData = new FormData(this.$refs.form);
          const { res, json } = await post(url, formData);

          if (json.status) {
            this.open = false;
            tableLoadingStartedAt = Date.now();
            this.tableLoading = true;
            try {
              await this.refreshTable();
              toast("success", json.message || "Data kib berhasil disimpan.");
            } catch (e) {
              toast("warning", "Data tersimpan, tetapi tabel gagal diperbarui.");
            }
          } else {
            if (json.errors) this.showErrors(json.errors);
            toast("error", json.message || `Gagal menyimpan data (${res.status}).`);
          }
        } catch (e) {
          toast("error", "Tidak dapat terhubung ke server.");
        } finally {
          if (tableLoadingStartedAt !== null) {
            await waitForMinimumLoading(tableLoadingStartedAt);
          }
          this.saving = false;
          this.tableLoading = false;
        }
      },

      remove(id, nama) {
        return deleteRecord({
          url: `${baseUrl()}master_kib/delete/${id}`,
          nama,
          label: "master kartu inventaris barang (KIB)",
          onLoading: () => { this.tableLoading = true; },
          onSuccess: async (json) => {
            try {
              await this.refreshTable();
              toast("success", json.message || "Data kib berhasil dihapus.");
            } catch (e) {
              toast("warning", "Data terhapus, tetapi tabel gagal diperbarui.");
            }
          },
          onFinish: () => { this.tableLoading = false; },
        });
      },
    }),
  );

  /* ------------------------ Master Kondisi Aset (CRUD memakai popup modal, salinan Karyawan) */
  Alpine.data("masterConditionCrud", () =>
    Object.assign(tableState(), {
      open: false,
      saving: false,
      tableLoading: false,
      modalLoading: false,
      passwordVisible: false,
      editId: null,

      init() {
        this.initTable();
      },

      async openCreate() {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Menyiapkan form...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        await waitForMinimumLoading(loadingStartedAt);
        this.resetForm();
        swal.close();
        this.modalLoading = false;
        this.open = true;
      },

      async openEdit(id) {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Memuat data...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        try {
          const request = fetch(`${baseUrl()}master_condition/get/${id}`, {
              credentials: "same-origin",
              headers: { "X-Requested-With": "XMLHttpRequest" },
            }).then(
              (res) => ({ res }),
              (error) => ({ error }),
            );
          const [{ res, error }] = await Promise.all([
            request,
            waitForMinimumLoading(loadingStartedAt),
          ]);
          if (error) throw error;
          if (res.status === 401) {
            window.location.href = baseUrl() + "login";
            return;
          }
          const json = await res.json();
          swal.close();
          if (!json.status) {
            toast("error", json.message || "Data tidak ditemukan.");
            return;
          }
          this.resetForm();
          this.editId = id;
          this.fill(json.data);
          this.open = true;
        } catch (e) {
          swal.close();
          toast("error", "Tidak dapat memuat data.");
        } finally {
          this.modalLoading = false;
        }
      },

      async refreshTable() {
        const res = await fetch(`${baseUrl()}master_condition/table`, {
          credentials: "same-origin",
          headers: { "X-Requested-With": "XMLHttpRequest" },
        });
        if (!res.ok) throw new Error("Gagal memuat ulang tabel.");

        const tbody = this.$root.querySelector("tbody");
        tbody.innerHTML = await res.text();
        this.rows = Array.from(tbody.querySelectorAll("tr[data-row]"));
        this.apply();
      },

      close() {
        this.open = false;
      },

      resetForm() {
        this.$refs.form.reset();
        this.clearErrors();
        this.editId = null;
        this.passwordVisible = false;
      },

      togglePassword() {
        this.passwordVisible = !this.passwordVisible;
      },

      fill(d) {
        const f = this.$refs.form;

        f.elements["condition_name"].value = String(d.condition_name || "");
        f.elements["description_condition"].value = String(d.description_condition || "");
        f.elements["is_active"].checked = String(d.is_active) === "1";
      },

      clearErrors() {
        this.$refs.form.querySelectorAll("[data-error-for]").forEach((p) => (p.textContent = ""));
        this.$refs.form.querySelectorAll(".border-error-500\\!").forEach((el) => {
          el.classList.remove("border-error-500!", "dark:border-error-500!");
        });
      },

      showErrors(errors) {
        Object.entries(errors).forEach(([name, msg]) => {
          const p = this.$refs.form.querySelector(`[data-error-for="${name}"]`);
          if (p) {
            p.textContent = msg;
          }
          this.$refs.form.querySelectorAll(`[name="${name}"]`).forEach((el) => {
            if (el.type !== "checkbox" && el.type !== "radio") {
              el.classList.add("border-error-500!", "dark:border-error-500!");
            }
          });
        });
      },

      async submit() {
        this.clearErrors();
        let tableLoadingStartedAt = null;
        this.saving = true;
        try {
          const url = this.editId
            ? `${baseUrl()}master_condition/update/${this.editId}`
            : `${baseUrl()}master_condition/store`;
          const formData = new FormData(this.$refs.form);
          const { res, json } = await post(url, formData);

          if (json.status) {
            this.open = false;
            tableLoadingStartedAt = Date.now();
            this.tableLoading = true;
            try {
              await this.refreshTable();
              toast("success", json.message || "Data kondisi aset berhasil disimpan.");
            } catch (e) {
              toast("warning", "Data tersimpan, tetapi tabel gagal diperbarui.");
            }
          } else {
            if (json.errors) this.showErrors(json.errors);
            toast("error", json.message || `Gagal menyimpan data (${res.status}).`);
          }
        } catch (e) {
          toast("error", "Tidak dapat terhubung ke server.");
        } finally {
          if (tableLoadingStartedAt !== null) {
            await waitForMinimumLoading(tableLoadingStartedAt);
          }
          this.saving = false;
          this.tableLoading = false;
        }
      },

      remove(id, nama) {
        return deleteRecord({
          url: `${baseUrl()}master_condition/delete/${id}`,
          nama,
          label: "master kondisi aset",
          onLoading: () => { this.tableLoading = true; },
          onSuccess: async (json) => {
            try {
              await this.refreshTable();
              toast("success", json.message || "Data kondisi aset berhasil dihapus.");
            } catch (e) {
              toast("warning", "Data terhapus, tetapi tabel gagal diperbarui.");
            }
          },
          onFinish: () => { this.tableLoading = false; },
        });
      },
    }),
  );

  /* ------------------------ Master Unit (CRUD memakai popup modal, salinan Karyawan) */
  Alpine.data("masterUnitCrud", () =>
    Object.assign(tableState(), {
      open: false,
      saving: false,
      tableLoading: false,
      modalLoading: false,
      passwordVisible: false,
      editId: null,

      init() {
        this.initTable();
      },

      async openCreate() {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Menyiapkan form...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        await waitForMinimumLoading(loadingStartedAt);
        this.resetForm();
        swal.close();
        this.modalLoading = false;
        this.open = true;
      },

      async openEdit(id) {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Memuat data...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        try {
          const request = fetch(`${baseUrl()}master_unit/get/${id}`, {
              credentials: "same-origin",
              headers: { "X-Requested-With": "XMLHttpRequest" },
            }).then(
              (res) => ({ res }),
              (error) => ({ error }),
            );
          const [{ res, error }] = await Promise.all([
            request,
            waitForMinimumLoading(loadingStartedAt),
          ]);
          if (error) throw error;
          if (res.status === 401) {
            window.location.href = baseUrl() + "login";
            return;
          }
          const json = await res.json();
          swal.close();
          if (!json.status) {
            toast("error", json.message || "Data tidak ditemukan.");
            return;
          }
          this.resetForm();
          this.editId = id;
          this.fill(json.data);
          this.open = true;
        } catch (e) {
          swal.close();
          toast("error", "Tidak dapat memuat data.");
        } finally {
          this.modalLoading = false;
        }
      },

      async refreshTable() {
        const res = await fetch(`${baseUrl()}master_unit/table`, {
          credentials: "same-origin",
          headers: { "X-Requested-With": "XMLHttpRequest" },
        });
        if (!res.ok) throw new Error("Gagal memuat ulang tabel.");

        const tbody = this.$root.querySelector("tbody");
        tbody.innerHTML = await res.text();
        this.rows = Array.from(tbody.querySelectorAll("tr[data-row]"));
        this.apply();
      },

      close() {
        this.open = false;
      },

      resetForm() {
        this.$refs.form.reset();
        this.clearErrors();
        this.editId = null;
        this.passwordVisible = false;
      },

      togglePassword() {
        this.passwordVisible = !this.passwordVisible;
      },

      fill(d) {
        const f = this.$refs.form;

        f.elements["unit_code"].value = String(d.unit_code || "");
        f.elements["unit_name"].value = String(d.unit_name || "");
        f.elements["description_unit"].value = String(d.description_unit || "");
        f.elements["is_active"].checked = String(d.is_active) === "1";
      },

      clearErrors() {
        this.$refs.form.querySelectorAll("[data-error-for]").forEach((p) => (p.textContent = ""));
        this.$refs.form.querySelectorAll(".border-error-500\\!").forEach((el) => {
          el.classList.remove("border-error-500!", "dark:border-error-500!");
        });
      },

      showErrors(errors) {
        Object.entries(errors).forEach(([name, msg]) => {
          const p = this.$refs.form.querySelector(`[data-error-for="${name}"]`);
          if (p) {
            p.textContent = msg;
          }
          this.$refs.form.querySelectorAll(`[name="${name}"]`).forEach((el) => {
            if (el.type !== "checkbox" && el.type !== "radio") {
              el.classList.add("border-error-500!", "dark:border-error-500!");
            }
          });
        });
      },

      async submit() {
        this.clearErrors();
        let tableLoadingStartedAt = null;
        this.saving = true;
        try {
          const url = this.editId
            ? `${baseUrl()}master_unit/update/${this.editId}`
            : `${baseUrl()}master_unit/store`;
          const formData = new FormData(this.$refs.form);
          const { res, json } = await post(url, formData);

          if (json.status) {
            this.open = false;
            tableLoadingStartedAt = Date.now();
            this.tableLoading = true;
            try {
              await this.refreshTable();
              toast("success", json.message || "Data Unit berhasil disimpan.");
            } catch (e) {
              toast("warning", "Data tersimpan, tetapi tabel gagal diperbarui.");
            }
          } else {
            if (json.errors) this.showErrors(json.errors);
            toast("error", json.message || `Gagal menyimpan data (${res.status}).`);
          }
        } catch (e) {
          toast("error", "Tidak dapat terhubung ke server.");
        } finally {
          if (tableLoadingStartedAt !== null) {
            await waitForMinimumLoading(tableLoadingStartedAt);
          }
          this.saving = false;
          this.tableLoading = false;
        }
      },

      remove(id, nama) {
        return deleteRecord({
          url: `${baseUrl()}master_unit/delete/${id}`,
          nama,
          label: "master unit",
          onLoading: () => { this.tableLoading = true; },
          onSuccess: async (json) => {
            try {
              await this.refreshTable();
              toast("success", json.message || "Data Unit berhasil dihapus.");
            } catch (e) {
              toast("warning", "Data terhapus, tetapi tabel gagal diperbarui.");
            }
          },
          onFinish: () => { this.tableLoading = false; },
        });
      },
    }),
  );

  /* ------------------------ Master Technical Team (CRUD memakai popup modal, salinan Karyawan) */
  Alpine.data("masterTechnicalTeamCrud", () =>
    Object.assign(tableState(), {
      open: false,
      saving: false,
      tableLoading: false,
      modalLoading: false,
      passwordVisible: false,
      editId: null,

      init() {
        this.initTable();
        this.initSelect2();
      },

      // dropdownParent wajib elemen modal, kalau tidak dropdown tampil di belakang modal
      initSelect2() {
        const $unit = $(this.$refs.form.elements["idmaster_unit"]);
        $unit.select2({
          width: "100%",
          placeholder: $unit.data("placeholder") || "Pilih...",
          allowClear: true,
          dropdownParent: $(this.$refs.modal),
          language: {
            noResults: () => "Unit tidak ditemukan",
            searching: () => "Mencari...",
          },
        });
        $unit.on("change", () => {
          const p = this.$refs.form.querySelector('[data-error-for="idmaster_unit"]');
          if (p) p.textContent = "";
          $unit.next(".select2-container").find(".select2-selection").removeClass("select2-invalid");
        });
      },

      async openCreate() {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Menyiapkan form...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        await waitForMinimumLoading(loadingStartedAt);
        this.resetForm();
        swal.close();
        this.modalLoading = false;
        this.open = true;
      },

      async openEdit(id) {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Memuat data...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        try {
          const request = fetch(`${baseUrl()}master_technical_team/get/${id}`, {
              credentials: "same-origin",
              headers: { "X-Requested-With": "XMLHttpRequest" },
            }).then(
              (res) => ({ res }),
              (error) => ({ error }),
            );
          const [{ res, error }] = await Promise.all([
            request,
            waitForMinimumLoading(loadingStartedAt),
          ]);
          if (error) throw error;
          if (res.status === 401) {
            window.location.href = baseUrl() + "login";
            return;
          }
          const json = await res.json();
          swal.close();
          if (!json.status) {
            toast("error", json.message || "Data tidak ditemukan.");
            return;
          }
          this.resetForm();
          this.editId = id;
          this.fill(json.data);
          this.open = true;
        } catch (e) {
          swal.close();
          toast("error", "Tidak dapat memuat data.");
        } finally {
          this.modalLoading = false;
        }
      },

      async refreshTable() {
        const res = await fetch(`${baseUrl()}master_technical_team/table`, {
          credentials: "same-origin",
          headers: { "X-Requested-With": "XMLHttpRequest" },
        });
        if (!res.ok) throw new Error("Gagal memuat ulang tabel.");

        const tbody = this.$root.querySelector("tbody");
        tbody.innerHTML = await res.text();
        this.rows = Array.from(tbody.querySelectorAll("tr[data-row]"));
        this.apply();
      },

      close() {
        this.open = false;
        $(this.$refs.form.elements["idmaster_unit"]).select2("close");
      },

      resetForm() {
        this.$refs.form.reset();
        $(this.$refs.form.elements["idmaster_unit"]).val(null).trigger("change");
        this.clearErrors();
        this.editId = null;
        this.passwordVisible = false;
      },

      togglePassword() {
        this.passwordVisible = !this.passwordVisible;
      },

      fill(d) {
        const f = this.$refs.form;

        f.elements["team_code"].value = String(d.team_code || "");
        f.elements["team_name"].value = String(d.team_name || "");
        f.elements["team_scope"].value = String(d.team_scope || "");
        f.elements["is_active"].checked = String(d.is_active) === "1";

        const $unit = $(f.elements["idmaster_unit"]);
        $unit.val(d.idmaster_unit ? String(d.idmaster_unit) : null).trigger("change");
      },

      clearErrors() {
        this.$refs.form.querySelectorAll("[data-error-for]").forEach((p) => (p.textContent = ""));
        this.$refs.form.querySelectorAll(".border-error-500\\!").forEach((el) => {
          el.classList.remove("border-error-500!", "dark:border-error-500!");
        });
        this.$refs.form.querySelectorAll(".select2-selection").forEach((el) => el.classList.remove("select2-invalid"));
      },

      showErrors(errors) {
        Object.entries(errors).forEach(([name, msg]) => {
          const p = this.$refs.form.querySelector(`[data-error-for="${name}"]`);
          if (p) p.textContent = msg;
          this.$refs.form.querySelectorAll(`[name="${name}"]`).forEach((el) => {
            if (el.type === "checkbox" || el.type === "radio") return;
            if (el.tagName === "SELECT") {
              $(el).next(".select2-container").find(".select2-selection").addClass("select2-invalid");
            } else {
              el.classList.add("border-error-500!", "dark:border-error-500!");
            }
          });
        });
      },

      async submit() {
        this.clearErrors();
        let tableLoadingStartedAt = null;
        this.saving = true;
        try {
          const url = this.editId
            ? `${baseUrl()}master_technical_team/update/${this.editId}`
            : `${baseUrl()}master_technical_team/store`;
          const formData = new FormData(this.$refs.form);
          const { res, json } = await post(url, formData);

          if (json.status) {
            this.open = false;
            tableLoadingStartedAt = Date.now();
            this.tableLoading = true;
            try {
              await this.refreshTable();
              toast("success", json.message || "Data Technical Team berhasil disimpan.");
            } catch (e) {
              toast("warning", "Data tersimpan, tetapi tabel gagal diperbarui.");
            }
          } else {
            if (json.errors) this.showErrors(json.errors);
            toast("error", json.message || `Gagal menyimpan data (${res.status}).`);
          }
        } catch (e) {
          toast("error", "Tidak dapat terhubung ke server.");
        } finally {
          if (tableLoadingStartedAt !== null) {
            await waitForMinimumLoading(tableLoadingStartedAt);
          }
          this.saving = false;
          this.tableLoading = false;
        }
      },

      remove(id, nama) {
        return deleteRecord({
          url: `${baseUrl()}master_technical_team/delete/${id}`,
          nama,
          label: "master technical team",
          onLoading: () => { this.tableLoading = true; },
          onSuccess: async (json) => {
            try {
              await this.refreshTable();
              toast("success", json.message || "Data Technical Team berhasil dihapus.");
            } catch (e) {
              toast("warning", "Data terhapus, tetapi tabel gagal diperbarui.");
            }
          },
          onFinish: () => { this.tableLoading = false; },
        });
      },
    }),
  );

  /* ------------------------ Master Room (CRUD memakai popup modal, salinan Karyawan) */
  Alpine.data("masterRoomCrud", () =>
    Object.assign(tableState(), {
      open: false,
      saving: false,
      tableLoading: false,
      modalLoading: false,
      passwordVisible: false,
      editId: null,

      init() {
        this.initTable();
        this.initSelect2Unit();
        this.initSelect2Building();
      },

      // dropdownParent wajib elemen modal, kalau tidak dropdown tampil di belakang modal
      initSelect2Unit() {
        const $unit = $(this.$refs.form.elements["idmaster_unit"]);
        $unit.select2({
          width: "100%",
          placeholder: $unit.data("placeholder") || "Pilih...",
          allowClear: true,
          dropdownParent: $(this.$refs.modal),
          language: {
            noResults: () => "Unit tidak ditemukan",
            searching: () => "Mencari...",
          },
        });
        $unit.on("change", () => {
          const p = this.$refs.form.querySelector('[data-error-for="idmaster_unit"]');
          if (p) p.textContent = "";
          $unit.next(".select2-container").find(".select2-selection").removeClass("select2-invalid");
        });
      },

      // dropdownParent wajib elemen modal, kalau tidak dropdown tampil di belakang modal
      initSelect2Building() {
        const $building = $(this.$refs.form.elements["idmaster_building"]);
        $building.select2({
          width: "100%",
          placeholder: $building.data("placeholder") || "Pilih...",
          allowClear: true,
          dropdownParent: $(this.$refs.modal),
          language: {
            noResults: () => "Gedung tidak ditemukan",
            searching: () => "Mencari...",
          },
        });
        $building.on("change", () => {
          const p = this.$refs.form.querySelector('[data-error-for="idmaster_building"]');
          if (p) p.textContent = "";
          $building.next(".select2-container").find(".select2-selection").removeClass("select2-invalid");
        });
      },

      async openCreate() {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Menyiapkan form...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        await waitForMinimumLoading(loadingStartedAt);
        this.resetForm();
        swal.close();
        this.modalLoading = false;
        this.open = true;
      },

      async openEdit(id) {
        if (this.modalLoading) return;
        const loadingStartedAt = Date.now();
        this.modalLoading = true;
        swal.fire({
          title: "Memuat data...",
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => swal.showLoading(),
        });
        try {
          const request = fetch(`${baseUrl()}master_room/get/${id}`, {
              credentials: "same-origin",
              headers: { "X-Requested-With": "XMLHttpRequest" },
            }).then(
              (res) => ({ res }),
              (error) => ({ error }),
            );
          const [{ res, error }] = await Promise.all([
            request,
            waitForMinimumLoading(loadingStartedAt),
          ]);
          if (error) throw error;
          if (res.status === 401) {
            window.location.href = baseUrl() + "login";
            return;
          }
          const json = await res.json();
          swal.close();
          if (!json.status) {
            toast("error", json.message || "Data tidak ditemukan.");
            return;
          }
          this.resetForm();
          this.editId = id;
          this.fill(json.data);
          this.open = true;
        } catch (e) {
          swal.close();
          toast("error", "Tidak dapat memuat data.");
        } finally {
          this.modalLoading = false;
        }
      },

      async refreshTable() {
        const res = await fetch(`${baseUrl()}master_room/table`, {
          credentials: "same-origin",
          headers: { "X-Requested-With": "XMLHttpRequest" },
        });
        if (!res.ok) throw new Error("Gagal memuat ulang tabel.");

        const tbody = this.$root.querySelector("tbody");
        tbody.innerHTML = await res.text();
        this.rows = Array.from(tbody.querySelectorAll("tr[data-row]"));
        this.apply();
      },

      close() {
        this.open = false;
        $(this.$refs.form.elements["idmaster_unit"]).select2("close");
        $(this.$refs.form.elements["idmaster_building"]).select2("close");
      },

      resetForm() {
        this.$refs.form.reset();
        $(this.$refs.form.elements["idmaster_unit"]).val(null).trigger("change");
        $(this.$refs.form.elements["idmaster_building"]).val(null).trigger("change");
        this.clearErrors();
        this.editId = null;
        this.passwordVisible = false;
      },

      togglePassword() {
        this.passwordVisible = !this.passwordVisible;
      },

      fill(d) {
        const f = this.$refs.form;

        f.elements["room_code"].value = String(d.room_code || "");
        f.elements["room_name"].value = String(d.room_name || "");
        f.elements["description_room"].value = String(d.description_room || "");
        f.elements["is_active"].checked = String(d.is_active) === "1";

        const $unit = $(f.elements["idmaster_unit"]);
        $unit.val(d.idmaster_unit ? String(d.idmaster_unit) : null).trigger("change");

        const $building = $(f.elements["idmaster_building"]);
        $building.val(d.idmaster_building ? String(d.idmaster_building) : null).trigger("change");
      },

      clearErrors() {
        this.$refs.form.querySelectorAll("[data-error-for]").forEach((p) => (p.textContent = ""));
        this.$refs.form.querySelectorAll(".border-error-500\\!").forEach((el) => {
          el.classList.remove("border-error-500!", "dark:border-error-500!");
        });
        this.$refs.form.querySelectorAll(".select2-selection").forEach((el) => el.classList.remove("select2-invalid"));
      },

      showErrors(errors) {
        Object.entries(errors).forEach(([name, msg]) => {
          const p = this.$refs.form.querySelector(`[data-error-for="${name}"]`);
          if (p) p.textContent = msg;
          this.$refs.form.querySelectorAll(`[name="${name}"]`).forEach((el) => {
            if (el.type === "checkbox" || el.type === "radio") return;
            if (el.tagName === "SELECT") {
              $(el).next(".select2-container").find(".select2-selection").addClass("select2-invalid");
            } else {
              el.classList.add("border-error-500!", "dark:border-error-500!");
            }
          });
        });
      },

      async submit() {
        this.clearErrors();
        let tableLoadingStartedAt = null;
        this.saving = true;
        try {
          const url = this.editId
            ? `${baseUrl()}master_room/update/${this.editId}`
            : `${baseUrl()}master_room/store`;
          const formData = new FormData(this.$refs.form);
          const { res, json } = await post(url, formData);

          if (json.status) {
            this.open = false;
            tableLoadingStartedAt = Date.now();
            this.tableLoading = true;
            try {
              await this.refreshTable();
              toast("success", json.message || "Data Ruangan berhasil disimpan.");
            } catch (e) {
              toast("warning", "Data tersimpan, tetapi tabel gagal diperbarui.");
            }
          } else {
            if (json.errors) this.showErrors(json.errors);
            toast("error", json.message || `Gagal menyimpan data (${res.status}).`);
          }
        } catch (e) {
          toast("error", "Tidak dapat terhubung ke server.");
        } finally {
          if (tableLoadingStartedAt !== null) {
            await waitForMinimumLoading(tableLoadingStartedAt);
          }
          this.saving = false;
          this.tableLoading = false;
        }
      },

      remove(id, nama) {
        return deleteRecord({
          url: `${baseUrl()}master_room/delete/${id}`,
          nama,
          label: "master room",
          onLoading: () => { this.tableLoading = true; },
          onSuccess: async (json) => {
            try {
              await this.refreshTable();
              toast("success", json.message || "Data Ruangan berhasil dihapus.");
            } catch (e) {
              toast("warning", "Data terhapus, tetapi tabel gagal diperbarui.");
            }
          },
          onFinish: () => { this.tableLoading = false; },
        });
      },
    }),
  );

  //////////////////////////////////////////////////////////////////////

  /* ------------------------ Master Vendor (CRUD halaman terpisah, pola Supplier) */
  Alpine.data("vendorList", () =>
    Object.assign(tableState(), {
      init() {
        this.initTable();
      },
      remove(id, nama) {
        return deleteRecord({
          url: `${baseUrl()}master_vendor/delete/${id}`,
          nama,
          label: "vendor",
          onSuccess: async () => {
            if (typeof window.__navigateMenu === "function") {
              await window.__navigateMenu(`${baseUrl()}master_vendor`, false);
            } else {
              window.location.reload();
            }
          },
        });
      },
    }),
  );

  /* ------------------------ Master Gedung (CRUD halaman terpisah, pola Supplier) */
  Alpine.data("buildingList", () =>
    Object.assign(tableState(), {
      init() {
        this.initTable();
      },
      remove(id, nama) {
        return deleteRecord({
          url: `${baseUrl()}master_building/delete/${id}`,
          nama,
          label: "gedung",
          onSuccess: async () => {
            if (typeof window.__navigateMenu === "function") {
              await window.__navigateMenu(`${baseUrl()}master_building`, false);
            } else {
              window.location.reload();
            }
          },
        });
      },
    }),
  );

  /* ------------------------ Master Gedung: form dengan pemilih titik di peta (Leaflet + OpenStreetMap) */
  Alpine.data("buildingForm", () => ({
    map: null,
    marker: null,
    mapLoading: true,
    mapError: "",
    locating: false,
    startLat: NaN,
    startLng: NaN,

    async init() {
      // Koordinat awal (mode edit) dibaca dari atribut data-lat/data-lng di elemen x-data.
      this.startLat = parseFloat(this.$el.dataset.lat);
      this.startLng = parseFloat(this.$el.dataset.lng);
      try {
        await loadLeaflet();
      } catch (e) {
        this.mapLoading = false;
        this.mapError = "Peta tidak dapat dimuat (periksa koneksi internet). Koordinat tetap bisa diisi manual.";
        return;
      }
      this.$nextTick(() => this.initMap());
    },

    destroy() {
      if (this.map) {
        this.map.remove();
        this.map = null;
      }
    },

    initMap() {
      const L = window.L;
      let lat = this.startLat;
      let lng = this.startLng;
      if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
        lat = parseFloat(this.$refs.lat.value);
        lng = parseFloat(this.$refs.lng.value);
      }
      const has = Number.isFinite(lat) && Number.isFinite(lng);
      if (has) {
        // pastikan kolom terisi (mode edit)
        this.$refs.lat.value = lat.toFixed(7);
        this.$refs.lng.value = lng.toFixed(7);
      }

      this.map = L.map(this.$refs.map).setView(has ? [lat, lng] : MAP_DEFAULT_CENTER, has ? 17 : MAP_DEFAULT_ZOOM);
      L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>',
      }).addTo(this.map);

      if (has) this.placeMarker(lat, lng);
      this.map.on("click", (e) => this.setPoint(e.latlng.lat, e.latlng.lng));

      this.mapLoading = false;
      // Ukuran kontainer bisa berubah setelah halaman selesai ditampilkan (perpindahan menu parsial):
      // hitung ulang ukuran lalu arahkan lagi ke titik koordinat.
      const recenter = () => {
        if (!this.map) return;
        this.map.invalidateSize();
        if (has) this.map.setView([lat, lng], 17);
      };
      setTimeout(recenter, 200);
      setTimeout(recenter, 800);
    },

    placeMarker(lat, lng) {
      const L = window.L;
      if (this.marker) {
        this.marker.setLatLng([lat, lng]);
        return;
      }
      this.marker = L.marker([lat, lng], { draggable: true }).addTo(this.map);
      this.marker.on("dragend", () => {
        const p = this.marker.getLatLng();
        this.setPoint(p.lat, p.lng, false);
      });
    },

    // Isi input dari titik peta (7 digit desimal = sesuai kolom decimal(10,7)).
    setPoint(lat, lng, pan = true) {
      lat = Math.max(-90, Math.min(90, lat));
      lng = ((((lng + 180) % 360) + 360) % 360) - 180; // peta bisa digeser melewati 180 derajat
      this.$refs.lat.value = lat.toFixed(7);
      this.$refs.lng.value = lng.toFixed(7);
      this.clearCoordErrors();
      if (this.map) {
        this.placeMarker(lat, lng);
        if (pan) this.map.panTo([lat, lng]);
      }
    },

    // Input diketik manual -> geser penanda ke koordinat itu.
    syncFromInputs() {
      const lat = parseFloat(String(this.$refs.lat.value).replace(",", "."));
      const lng = parseFloat(String(this.$refs.lng.value).replace(",", "."));
      if (Number.isFinite(lat) && Number.isFinite(lng) && Math.abs(lat) <= 90 && Math.abs(lng) <= 180) {
        this.setPoint(lat, lng);
        if (this.map) this.map.setView([lat, lng], Math.max(this.map.getZoom(), 17));
      }
    },

    clearPoint() {
      this.$refs.lat.value = "";
      this.$refs.lng.value = "";
      this.clearCoordErrors();
      if (this.marker) {
        this.marker.remove();
        this.marker = null;
      }
    },

    clearCoordErrors() {
      ["latitude", "longitude"].forEach((name) => {
        const p = this.$root.querySelector(`[data-error-for="${name}"]`);
        if (p) p.textContent = "";
      });
    },

    locate() {
      if (!navigator.geolocation) {
        toast("error", "Browser tidak mendukung pencarian lokasi.");
        return;
      }
      this.locating = true;
      navigator.geolocation.getCurrentPosition(
        (pos) => {
          this.locating = false;
          this.setPoint(pos.coords.latitude, pos.coords.longitude);
          if (this.map) this.map.setView([pos.coords.latitude, pos.coords.longitude], 18);
        },
        () => {
          this.locating = false;
          toast("error", "Lokasi tidak dapat diambil. Pastikan izin lokasi aktif (butuh HTTPS atau localhost).");
        },
        { enableHighAccuracy: true, timeout: 10000 },
      );
    },
  }));

  /* ------------------------ Master Barang (CRUD halaman terpisah, pola Supplier) */
  Alpine.data("productList", () =>
    Object.assign(tableState(), {
      init() {
        this.initTable();
      },
      remove(id, nama) {
        return deleteRecord({
          url: `${baseUrl()}master_product/delete/${id}`,
          nama,
          label: "barang",
          onSuccess: async () => {
            if (typeof window.__navigateMenu === "function") {
              await window.__navigateMenu(`${baseUrl()}master_product`, false);
            } else {
              window.location.reload();
            }
          },
        });
      },
    }),
  );

  /* ------------------------ Master Barang: form dengan dropdown select2 (Kategori & KIB) */
  Alpine.data("productForm", () => ({
    init() {
      this.$nextTick(() => this.initSelect2());
    },

    // Semua <select data-select2> di form ini dijadikan dropdown yang bisa dicari.
    // Form ini halaman penuh (bukan modal), jadi tidak perlu dropdownParent.
    initSelect2() {
      [
        this.$refs.form.elements["idmaster_category_product"],
        this.$refs.form.elements["idmaster_kib"],
      ].forEach((el) => {
        const $el = $(el);
        $el.select2({
          width: "100%",
          placeholder: $el.data("placeholder") || "Pilih...",
          allowClear: true,
          minimumResultsForSearch: 0,
          language: {
            noResults: () => "Data tidak ditemukan",
            searching: () => "Mencari...",
          },
        });

        if (el.dataset.invalid) {
          $el.next(".select2-container").find(".select2-selection").addClass("select2-invalid");
        }

        $el.on("change", () => {
          const p = this.$refs.form.querySelector(`[data-error-for="${el.name}"]`);
          if (p) p.textContent = "";
          $el.next(".select2-container").find(".select2-selection").removeClass("select2-invalid");
        });
      });
    },

    destroy() {
      ["idmaster_category_product", "idmaster_kib"].forEach((name) => {
        const $el = $(this.$refs.form.elements[name]);
        if ($el.data("select2")) $el.select2("destroy");
      });
    },
  }));

  /* ------------------------ Aset KIB A (Tanah): daftar */
  Alpine.data("kibAList", () =>
    Object.assign(tableState(), {
      init() {
        this.initTable();
      },
      remove(id, nama) {
        return deleteRecord({
          url: `${baseUrl()}aset_kib_a/delete/${id}`,
          nama,
          label: "KIB A (Tanah)",
          onSuccess: async () => {
            if (typeof window.__navigateMenu === "function") {
              await window.__navigateMenu(`${baseUrl()}aset_kib_a`, false);
            } else {
              window.location.reload();
            }
          },
        });
      },
    }),
  );

  Alpine.data("KibAForm", () => ({
    init() {
      this.$nextTick(() => this.initSelect2());
    },

    // Semua <select data-select2> di form ini dijadikan dropdown yang bisa dicari.
    // Form ini halaman penuh (bukan modal), jadi tidak perlu dropdownParent.
    initSelect2() {
      [
        this.$refs.form.elements["idmaster_product"],
        this.$refs.form.elements["idmaster_acquisition_source"],
        this.$refs.form.elements["idmaster_unit"],
        this.$refs.form.elements["idmaster_condition"],
      ].forEach((el) => {
        const $el = $(el);
        $el.select2({
          width: "100%",
          placeholder: $el.data("placeholder") || "Pilih...",
          allowClear: true,
          minimumResultsForSearch: 0,
          language: {
            noResults: () => "Data tidak ditemukan",
            searching: () => "Mencari...",
          },
        });

        if (el.dataset.invalid) {
          $el.next(".select2-container").find(".select2-selection").addClass("select2-invalid");
        }

        $el.on("change", () => {
          const p = this.$refs.form.querySelector(`[data-error-for="${el.name}"]`);
          if (p) p.textContent = "";
          $el.next(".select2-container").find(".select2-selection").removeClass("select2-invalid");
        });
      });
    },

    destroy() {
      ["idmaster_product", "idmaster_acquisition_source", "idmaster_unit", "idmaster_condition"].forEach((name) => {
        const $el = $(this.$refs.form.elements[name]);
        if ($el.data("select2")) $el.select2("destroy");
      });
    },
  }));

  Alpine.data("KibBForm", () => {
    const selectNames = [
      "idmaster_product",
      "idmaster_acquisition_source",
      "idmaster_funding_source",
      "idmaster_vendor",
      "idmaster_unit",
      "idmaster_condition",
      "idmaster_building",
      "idmaster_room",
    ];

    return {
      init() {
        this.$nextTick(() => this.initSelect2());
      },

      initSelect2() {
        selectNames.forEach((name) => {
          const el = this.$refs.form.elements[name];
          const $el = $(el);
          $el.select2({
            width: "100%",
            placeholder: $el.data("placeholder") || "Pilih...",
            allowClear: true,
            minimumResultsForSearch: 0,
            language: {
              noResults: () => "Data tidak ditemukan",
              searching: () => "Mencari...",
            },
          });

          if (el.dataset.invalid) {
            $el.next(".select2-container").find(".select2-selection").addClass("select2-invalid");
          }

          $el.on("change", () => {
            const p = this.$refs.form.querySelector(`[data-error-for="${name}"]`);
            if (p) p.textContent = "";
            $el.next(".select2-container").find(".select2-selection").removeClass("select2-invalid");
          });
        });
      },

      destroy() {
        selectNames.forEach((name) => {
          const $el = $(this.$refs.form.elements[name]);
          if ($el.data("select2")) $el.select2("destroy");
        });
      },
    };
  });

  
  /* ------------------------ Aset KIB B (Peralatan dan Mesin): daftar */
  Alpine.data("kibBList", () =>
    Object.assign(tableState(), {
      init() {
        this.initTable();
      },
      remove(id, nama) {
        return deleteRecord({
          url: `${baseUrl()}aset_kib_b/delete/${id}`,
          nama,
          label: "aset",
          onSuccess: async () => {
            if (typeof window.__navigateMenu === "function") {
              await window.__navigateMenu(`${baseUrl()}aset_kib_b`, false);
            } else {
              window.location.reload();
            }
          },
        });
      },
    }),
  );
    
  /* ------------------------ Master Supplier (CRUD halaman terpisah) */
  Alpine.data("supplierList", () =>
    Object.assign(tableState(), {
      init() {
        this.initTable();
      },
      remove(id, nama) {
        return deleteRecord({
          url: `${baseUrl()}supplier/delete/${id}`,
          nama,
          label: "supplier",
          onSuccess: async () => {
            if (typeof window.__navigateMenu === "function") {
              await window.__navigateMenu(`${baseUrl()}supplier`, false);
            } else {
              window.location.reload();
            }
          },
        });
      },
    }),
  );
}

/* --------------------------------------------------- handler global halaman */
document.addEventListener("DOMContentLoaded", () => {
  // notifikasi flashdata dari CodeIgniter
  const flash = window.__flash || {};
  if (flash.success) toast("success", flash.success);
  if (flash.error) toast("error", flash.error);

  // error validasi dari halaman form (non-AJAX)
  const pd = window.__pageData || {};
  if (pd.swalError) {
    swal.fire({ icon: "error", title: "Data belum valid", text: pd.swalError });
  }
  renderSupplierErrors(pd.supplierErrors);

  // konfirmasi logout
  document.querySelectorAll("[data-logout]").forEach((a) => {
    a.addEventListener("click", async (e) => {
      e.preventDefault();
      const r = await swal.fire({
        icon: "question",
        title: "Keluar dari aplikasi?",
        text: "Sesi Anda akan diakhiri.",
        showCancelButton: true,
        confirmButtonText: "Ya, keluar",
        cancelButtonText: "Batal",
        reverseButtons: true,
      });
      if (r.isConfirmed) window.location.href = a.getAttribute("href");
    });
  });

  // Delegasi agar form Supplier tetap bekerja setelah halaman dimuat secara partial.
  document.addEventListener("submit", async (e) => {
    const form = e.target;
    if (!(form instanceof HTMLFormElement) || !form.matches("form[data-confirm-save]")) return;

    e.preventDefault();
    const r = await confirmSave();
    if (!r.isConfirmed) return;
    if (typeof window.__submitPartialForm === "function") {
      await window.__submitPartialForm(form);
    } else {
      HTMLFormElement.prototype.submit.call(form);
    }
  });
});

document.addEventListener("app:page-updated", () => {
  const pageData = window.__pageData || {};
  renderSupplierErrors(pageData.supplierErrors);
  if (pageData.swalError) {
    swal.fire({ icon: "error", title: "Data belum valid", text: pageData.swalError });
  }
  if (pageData.success) toast("success", pageData.success);
  if (pageData.error) toast("error", pageData.error);
});

function renderSupplierErrors(errors) {
  // const form = document.getElementById("supplier-form");
  // if (!form || !errors) return;

  // Object.entries(errors).forEach(([field, message]) => {
  //   const placeholder = form.querySelector(`[data-error-for="${CSS.escape(field)}"]`);
  //   if (placeholder) placeholder.textContent = message;
  // });

  const form = document.querySelector("form[data-confirm-save]"); // form Supplier & Vendor
  if (!form || !errors) return;

  Object.entries(errors).forEach(([field, message]) => {
    const placeholder = form.querySelector(`[data-error-for="${CSS.escape(field)}"]`);
    if (placeholder) placeholder.textContent = message;
  });
}

export { Swal, swal, toast };
