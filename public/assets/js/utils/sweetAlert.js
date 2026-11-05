export function showSuccess(message) {
  return Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: message,
    showConfirmButton: false,
    timer: 1500,
  })
}

export function showError(message) {
  return Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: message,
    confirmButtonText: 'OK'
  })
}

export function showWarning(message) {
  return Swal.fire({
    icon: 'warning',
    title: 'Peringatan',
    text: message,
    showCancelButton: true,
    confirmButtonText: 'Ya, lanjutkan',
    cancelButtonText: 'Batal'
  })
}

export function showInfo(message) {
  return Swal.fire({
    icon: 'info',
    title: 'Informasi',
    text: message,
    confirmButtonText: 'OK'
  })
}