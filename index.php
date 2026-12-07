<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Track Your Order</title>
<style>
  * { box-sizing: border-box; font-family: system-ui, sans-serif; }
  body { background: #f3f4f6; margin: 0; padding: 24px; }
  .wrap { max-width: 700px; margin: auto; }
  h1 { text-align: center; }
  .sub { text-align: center; color: #555; margin-bottom: 24px; }
  form { display: flex; gap: 8px; margin-bottom: 24px; }
  input { flex: 1; padding: 12px; border: 1px solid #ccc; border-radius: 8px; }
  button { background: #2563eb; color: #fff; border: 0; padding: 12px 24px;
           border-radius: 8px; cursor: pointer; }
  button:hover { background: #1d4ed8; }
  .card { background: #fff; border-radius: 12px; padding: 20px;
          box-shadow: 0 2px 8px rgba(0,0,0,.08); }
  .error { background: #fee2e2; color: #b91c1c; padding: 12px;
           border-radius: 8px; margin-bottom: 16px; }
  .steps { display: flex; justify-content: space-between; margin-bottom: 24px; }
  .step { flex: 1; text-align: center; }
  .circle { width: 40px; height: 40px; border-radius: 50%; background: #d1d5db;
            color: #fff; display: flex; align-items: center; justify-content: center;
            margin: 0 auto; font-weight: bold; }
  .circle.done { background: #22c55e; }
  .label { font-size: 11px; margin-top: 6px; color: #444; }
  .details p { margin: 8px 0; font-size: 14px; }
  .badge { background: #dbeafe; color: #1e40af; padding: 4px 10px;
           border-radius: 999px; font-size: 12px; }
</style>
</head>
<body>
<div class="wrap">
  <h1>📦 Track Your Order</h1>
  <p class="sub">Apna tracking number enter karein</p>

  <form id="trackForm">
    <input type="text" id="tnum" placeholder="e.g. TRK123456" required>
    <button type="submit">Track</button>
  </form>

  <div id="result"></div>
</div>

<script>
const steps = ['Pending','Processing','Shipped','Out for Delivery','Delivered'];

document.getElementById('trackForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const tnum = document.getElementById('tnum').value.trim();
  const box = document.getElementById('result');
  box.innerHTML = '<p>Searching...</p>';

  const res = await fetch('track.php?num=' + encodeURIComponent(tnum));
  const data = await res.json();

  if (!data.success) {
    box.innerHTML = `<div class="error">${data.message}</div>`;
    return;
  }

  const o = data.order;
  const current = steps.indexOf(o.status);
  const cancelled = o.status === 'Cancelled';

  let stepsHtml = steps.map((s, i) => `
    <div class="step">
      <div class="circle ${i <= current && !cancelled ? 'done' : ''}">
        ${i <= current && !cancelled ? '✓' : i + 1}
      </div>
      <div class="label">${s}</div>
    </div>`).join('');

  box.innerHTML = `
    <div class="card">
      ${cancelled ? '<p style="color:#b91c1c;font-weight:bold">❌ Order Cancelled</p>'
                  : `<div class="steps">${stepsHtml}</div>`}
      <hr>
      <div class="details">
        <p><b>Tracking:</b> ${o.tracking_number}</p>
        <p><b>Customer:</b> ${o.customer_name}</p>
        <p><b>Phone:</b> ${o.phone ?? '-'}</p>
        <p><b>Product:</b> ${o.product_name} (x${o.quantity})</p>
        <p><b>Price:</b> Rs ${o.price}</p>
        <p><b>Courier:</b> ${o.courier ?? '-'}</p>
        <p><b>Address:</b> ${o.address ?? '-'}</p>
        <p><b>Status:</b> <span class="badge">${o.status}</span></p>
        <p style="color:#888;font-size:12px">
          Order date: ${new Date(o.created_at).toLocaleString()}
        </p>
      </div>
    </div>`;
});
</script>
</body>
</html>