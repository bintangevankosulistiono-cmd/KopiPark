const csrfToken = document.getElementById('csrfToken').value;
const editModalElement = document.getElementById('editReportModal');
const deleteModalElement = document.getElementById('deleteReportModal');
const editModal = bootstrap.Modal.getOrCreateInstance(editModalElement);
const deleteModal = bootstrap.Modal.getOrCreateInstance(deleteModalElement);
const editForm = document.getElementById('editReportForm');
const saveReportButton = document.getElementById('saveReportButton');
const editReportMessage = document.getElementById('editReportMessage');
const deleteReportMessage = document.getElementById('deleteReportMessage');
const confirmDeleteButton = document.getElementById('confirmDeleteReport');

document.querySelectorAll('.edit-report-button').forEach((button) => {
  button.addEventListener('click', () => {
    document.getElementById('editReportId').value = button.dataset.id;
    document.getElementById('editReportName').value = button.dataset.name;
    document.getElementById('editReportStatus').value = button.dataset.status;
    document.getElementById('editReportLatitude').value = button.dataset.latitude;
    document.getElementById('editReportLongitude').value = button.dataset.longitude;
    editReportMessage.textContent = '';
    editForm.classList.remove('was-validated');
    editModal.show();
  });
});

document.querySelectorAll('.delete-report-button').forEach((button) => {
  button.addEventListener('click', () => {
    document.getElementById('deleteReportId').value = button.dataset.id;
    document.getElementById('deleteReportName').textContent = button.dataset.name;
    deleteReportMessage.textContent = '';
    deleteModal.show();
  });
});

editForm.addEventListener('submit', async (event) => {
  event.preventDefault();
  if (!editForm.checkValidity()) {
    editForm.classList.add('was-validated');
    return;
  }

  saveReportButton.disabled = true;
  const data = new FormData(editForm);
  data.append('csrf_token', csrfToken);
  try {
    const response = await fetch('ubah_laporan.php', {
      method: 'POST',
      body: data,
      headers: { Accept: 'application/json' }
    });
    const result = await response.json();
    if (!response.ok || !result.success) {
      throw new Error(result.message || 'Laporan gagal diperbarui.');
    }
    editReportMessage.textContent = result.message;
    window.location.reload();
  } catch (error) {
    editReportMessage.textContent = error.message;
  } finally {
    saveReportButton.disabled = false;
  }
});

confirmDeleteButton.addEventListener('click', async () => {
  confirmDeleteButton.disabled = true;
  const data = new FormData();
  data.append('id', document.getElementById('deleteReportId').value);
  data.append('csrf_token', csrfToken);
  try {
    const response = await fetch('hapus_laporan.php', {
      method: 'POST',
      body: data,
      headers: { Accept: 'application/json' }
    });
    const result = await response.json();
    if (!response.ok || !result.success) {
      throw new Error(result.message || 'Laporan gagal dihapus.');
    }
    deleteReportMessage.textContent = result.message;
    window.location.reload();
  } catch (error) {
    deleteReportMessage.textContent = error.message;
  } finally {
    confirmDeleteButton.disabled = false;
  }
});
