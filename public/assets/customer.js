const quantityInputs = Array.from(document.querySelectorAll('input[data-menu-quantity]'));
const summaryItems = document.querySelector('#order-summary-items');
const summaryTotal = document.querySelector('#order-summary-total');
const clearOrderButton = document.querySelector('[data-clear-order]');
const maxQuantity = 20;

function formatPeso(value) {
  return `PHP ${value.toFixed(2)}`;
}

function updateOrderSummary() {
  if (!summaryItems || !summaryTotal) {
    return;
  }

  const selectedItems = quantityInputs
    .map((input) => {
      const quantity = Number.parseInt(input.value || '0', 10);
      const price = Number.parseFloat(input.dataset.menuPrice || '0');

      return {
        name: input.dataset.menuName || 'Menu item',
        quantity,
        subtotal: quantity * price,
      };
    })
    .filter((item) => item.quantity > 0);

  if (selectedItems.length === 0) {
    summaryItems.className = 'summary-empty';
    summaryItems.textContent = 'No items selected yet.';
    summaryTotal.textContent = formatPeso(0);
    return;
  }

  const total = selectedItems.reduce((sum, item) => sum + item.subtotal, 0);
  summaryItems.className = 'summary-mini-list';
  summaryItems.replaceChildren();

  selectedItems.forEach((item) => {
    const row = document.createElement('div');
    const label = document.createElement('span');
    const amount = document.createElement('strong');

    label.textContent = `${item.name} x ${item.quantity}`;
    amount.textContent = formatPeso(item.subtotal);
    row.append(label, amount);
    summaryItems.append(row);
  });

  summaryTotal.textContent = formatPeso(total);
}

quantityInputs.forEach((input) => {
  const stepper = input.closest('[data-stepper]');
  const minusButton = stepper?.querySelector('[data-quantity-minus]');
  const plusButton = stepper?.querySelector('[data-quantity-plus]');
  const count = stepper?.querySelector('[data-quantity-count]');

  function setQuantity(value) {
    const quantity = Math.max(0, Math.min(maxQuantity, value));
    input.value = String(quantity);

    if (count) {
      count.textContent = String(quantity);
    }

    if (minusButton) {
      minusButton.classList.toggle('is-hidden', quantity === 0);
      minusButton.disabled = quantity === 0;
    }

    if (plusButton) {
      plusButton.disabled = quantity >= maxQuantity;
    }

    updateOrderSummary();
  }

  minusButton?.addEventListener('click', () => {
    setQuantity(Number.parseInt(input.value || '0', 10) - 1);
  });

  plusButton?.addEventListener('click', () => {
    setQuantity(Number.parseInt(input.value || '0', 10) + 1);
  });

  setQuantity(Number.parseInt(input.value || '0', 10));
});

clearOrderButton?.addEventListener('click', () => {
  quantityInputs.forEach((input) => {
    const stepper = input.closest('[data-stepper]');
    const minusButton = stepper?.querySelector('[data-quantity-minus]');
    const plusButton = stepper?.querySelector('[data-quantity-plus]');
    const count = stepper?.querySelector('[data-quantity-count]');

    input.value = '0';

    if (count) {
      count.textContent = '0';
    }

    if (minusButton) {
      minusButton.classList.add('is-hidden');
      minusButton.disabled = true;
    }

    if (plusButton) {
      plusButton.disabled = false;
    }
  });

  updateOrderSummary();
});

updateOrderSummary();
