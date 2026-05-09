let submitting = false;

document.addEventListener('submit', () => {
  submitting = true;
});

window.setInterval(() => {
  if (!submitting && document.visibilityState === 'visible') {
    window.location.reload();
  }
}, 10000);

