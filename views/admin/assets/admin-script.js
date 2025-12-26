/**
 * Admin JavaScript Functions
 */

// Format số thành tiền tệ
function formatCurrency(amount) {
  return new Intl.NumberFormat("vi-VN", {
    style: "currency",
    currency: "VND",
  }).format(amount);
}

// Confirm delete
function confirmDelete(itemName) {
  return confirm(`Bạn có chắc chắn muốn xóa "${itemName}" không?`);
}

// Show alert message
function showAlert(message, type = "success") {
  const alert = document.createElement("div");
  alert.className = `alert alert-${type}`;
  alert.textContent = message;

  const container = document.querySelector(".admin-content");
  container.insertBefore(alert, container.firstChild);

  setTimeout(() => {
    alert.remove();
  }, 5000);
}

// Close modal
function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.classList.remove("show");
  }
}

// Open modal
function openModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.classList.add("show");
  }
}

// Handle form submission
function handleFormSubmit(formId, action, callback) {
  const form = document.getElementById(formId);
  if (!form) return;

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const formData = new FormData(form);

    fetch(action, {
      method: "POST",
      body: formData,
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          showAlert(data.message, "success");
          if (callback) callback(data);
        } else {
          showAlert(data.message || "Có lỗi xảy ra", "danger");
        }
      })
      .catch((error) => {
        console.error("Error:", error);
        showAlert("Lỗi kết nối", "danger");
      });
  });
}

// Table search
function searchTable(inputId, tableId) {
  const input = document.getElementById(inputId);
  const table = document.getElementById(tableId);
  const rows = table.querySelectorAll("tbody tr");

  input.addEventListener("keyup", function () {
    const term = this.value.toLowerCase();

    rows.forEach((row) => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(term) ? "" : "none";
    });
  });
}

// Status badge color
function getStatusBadge(status) {
  const statusMap = {
    "Chờ duyệt": "pending",
    "Đã duyệt": "approved",
    "Đang giao": "shipping",
    "Đã giao": "delivered",
    "Đã hủy": "cancelled",
    active: "active",
    inactive: "inactive",
  };

  const badgeClass = statusMap[status] || "secondary";
  return `<span class="badge ${badgeClass}">${status}</span>`;
}

// Batch operations
function selectAllCheckboxes(masterId, checkboxClass) {
  const master = document.getElementById(masterId);
  const checkboxes = document.querySelectorAll(`.${checkboxClass}`);

  master.addEventListener("change", function () {
    checkboxes.forEach((cb) => {
      cb.checked = this.checked;
    });
  });
}

// Export table to CSV
function exportTableToCSV(tableId, filename) {
  const table = document.getElementById(tableId);
  const csv = [];

  // Get headers
  const headers = [];
  table.querySelectorAll("thead th").forEach((th) => {
    headers.push(th.textContent);
  });
  csv.push(headers.join(","));

  // Get rows
  table.querySelectorAll("tbody tr").forEach((tr) => {
    const row = [];
    tr.querySelectorAll("td").forEach((td) => {
      row.push('"' + td.textContent.replace(/"/g, '""') + '"');
    });
    csv.push(row.join(","));
  });

  // Download
  const blob = new Blob([csv.join("\n")], { type: "text/csv" });
  const url = window.URL.createObjectURL(blob);
  const a = document.createElement("a");
  a.href = url;
  a.download = filename + ".csv";
  a.click();
}

// Print
function printContent(elementId) {
  const content = document.getElementById(elementId).innerHTML;
  const printWindow = window.open("", "", "height=400,width=800");
  printWindow.document.write("<html><head><title>In</title></head><body>");
  printWindow.document.write(content);
  printWindow.document.write("</body></html>");
  printWindow.document.close();
  printWindow.print();
}

document.addEventListener("DOMContentLoaded", function () {
  console.log("Admin scripts loaded");
});
