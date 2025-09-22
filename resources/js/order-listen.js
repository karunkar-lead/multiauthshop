const customerId = window.CUSTOMER_ID; // Output this variable from Blade with logged-in customer's ID

window.Echo.private(`orders.${customerId}`)
  .listen('OrderStatusUpdated', (e) => {
    alert(`Order ${e.order_id} status: ${e.status}`); // Replace alert with nicer toast/notification
  });
