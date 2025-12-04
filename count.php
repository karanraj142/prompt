<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Local Visitor Count</title></head>
<body>
  <h1>Site</h1>
  <p>Your visits from this browser: <span id="myvis">0</span></p>
  <p>Browser-local total visits (this browser only): <span id="totallocal">0</span></p>

<script>
  const myvisEl = document.getElementById('myvis');
  const totalEl = document.getElementById('totallocal');

  // Increment per-browser total visits
  const totalKey = 'site_total_visits_local';
  let total = parseInt(localStorage.getItem(totalKey) || '0', 10);
  total += 1;
  localStorage.setItem(totalKey, total);

  // Track if this device/user saw the page before (unique per-browser)
  const uniqueKey = 'site_seen_unique';
  let seen = localStorage.getItem(uniqueKey);
  if (!seen) {
    // mark as seen
    localStorage.setItem(uniqueKey, Date.now());
    // you can also increment a per-browser-unique counter if needed
  }

  myvisEl.textContent = localStorage.getItem('site_visit_count_user') || '1';
  totalEl.textContent = total;
</script>
</body>
</html>