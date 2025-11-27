<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bubble Sort UI</title>


<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  :root{
    --accent: #0f172a; 
    --muted: #5b6470;
    --card-bg: rgba(255,255,255,0.95);
    --panel: #f8fafc;
  }

  html,body{ height:100%; font-family: 'Inter', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; background: linear-gradient(135deg,#fffde7 0%, #fff 40%, #eaf6ff 100%); color:var(--accent); }

  
  .vh-center{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:2rem;
  }

  .sort-card{
    width:100%;
    max-width:980px;
    border-radius:16px;
    background:var(--card-bg);
    box-shadow: 0 12px 30px rgba(15,23,42,0.08);
    overflow:hidden;
  }

  .card-body{
    padding:1.6rem;
  }

  h3.card-title{ font-weight:700; color:var(--accent); margin-bottom:0.75rem; letter-spacing:-0.2px; }
  label.form-label{ font-weight:600; color:var(--muted); }

  .form-control, .form-select { border-radius:12px; padding:0.9rem 1rem; font-weight:500; }
  .btn-primary{
    background:#0d6efd;
    border-color:#0d6efd;
    border-radius:12px;
    font-weight:600;
    padding:0.7rem 1rem;
  }
  .btn-ghost{
    background:transparent;
    border-radius:12px;
    color:var(--accent);
    border:1px solid rgba(15,23,42,0.06);
  }

  .results-row{ margin-top:1.25rem; gap:1rem; display:flex; flex-wrap:wrap; }
  .result-card{ flex:1 1 calc(33.333% - 0.7rem); min-width:200px; background:var(--panel); border-radius:12px; padding:1rem; border:1px solid rgba(15,23,42,0.03); }
  .result-card h6{ font-size:0.85rem; color:var(--muted); margin-bottom:0.5rem; }
  .result-card p{ margin:0; font-weight:600; color:var(--accent); }

  
  .canvas-wrap{ margin-top:1rem; display:flex; gap:1rem; flex-wrap:wrap; align-items:flex-end; justify-content:space-between; }
  .canvas-box{ flex:1 1 48%; background:linear-gradient(180deg,#ffffff,#fbfdff); border-radius:10px; padding:12px; border:1px solid rgba(15,23,42,0.03); min-height:120px; display:flex; flex-direction:column; }
  .canvas-title{ font-size:0.9rem; color:var(--muted); margin-bottom:8px; font-weight:600; }
  .bars{ display:flex; align-items:flex-end; gap:6px; height:120px; width:100%; padding:8px; box-sizing:border-box; }
  .bar{
    flex:1 1 auto;
    display:flex;
    align-items:flex-end;
    justify-content:center;
    border-radius:6px 6px 0 0;
    min-width:14px;
    max-width:48px;
    font-size:0.75rem;
    font-weight:700;
    padding-bottom:4px;
    color: #fff;
    box-shadow: 0 6px 12px rgba(13,20,40,0.06);
  }
  .bar-val{ transform:translateY(-4px); }

 
  @media (max-width: 767px){
    .result-card{ flex:1 1 100%; }
    .canvas-box{ flex:1 1 100%; }
    .bars{ gap:4px; height:96px; }
  }
</style>
</head>
<body>
<div class="vh-center">
  <div class="sort-card">
    <div class="card-body">
      <div class="d-flex align-items-start justify-content-between mb-3">
        <div>
          <h3 class="card-title">Bubble Sort Visual</h3>
          <div class="text-muted">Type numbers separated with commas and choose order — bright UI, clearer fonts.</div>
        </div>
        <div class="text-end">
          <small class="text-muted">Algorithm: Bubble Sort • Stable</small>
        </div>
      </div>

  
      <form method="post" class="row g-3" id="sortForm" novalidate>
        <div class="col-12">
          <label class="form-label">Enter numbers (comma separated)</label>
          <input type="text" name="numbers" class="form-control" placeholder="e.g. 9,2,7,4,3" required
            value="<?php echo isset($_POST['numbers']) ? htmlspecialchars($_POST['numbers']) : ''; ?>">
        </div>

        <div class="col-md-6">
          <label class="form-label">Order</label>
          <select name="order" class="form-select">
            <option value="asc" <?php echo (isset($_POST['order']) && $_POST['order']==='asc')? 'selected': ''; ?>>Ascending</option>
            <option value="desc" <?php echo (isset($_POST['order']) && $_POST['order']==='desc')? 'selected': ''; ?>>Descending</option>
          </select>
        </div>

        <div class="col-md-6 d-flex align-items-end">
          <button type="submit" class="btn btn-primary w-100">Sort</button>
        </div>
      </form>

   
      <?php
      function bubbleSort($arr, $order) {
          $n = count($arr);
          $swaps = 0;
          for ($i = 0; $i < $n - 1; $i++) {
              for ($j = 0; $j < $n - $i - 1; $j++) {
                  if (($order == "asc" && $arr[$j] > $arr[$j+1]) || ($order == "desc" && $arr[$j] < $arr[$j+1])) {
                      $tmp = $arr[$j];
                      $arr[$j] = $arr[$j+1];
                      $arr[$j+1] = $tmp;
                      $swaps++;
                  }
              }
          }
          return ["sorted" => $arr, "swaps" => $swaps];
      }

      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
          
          $raw = str_replace(' ', '', $_POST['numbers']);
          $pieces = array_filter(explode(',', $raw), function($v){ return $v !== ''; });
          $numbers = array_map('intval', $pieces);
          $order = ($_POST['order'] === 'desc') ? 'desc' : 'asc';
          $result = bubbleSort($numbers, $order);

          $orig = $numbers;
          $sorted = $result['sorted'];
         
          $maxVal = 1;
          if (count($orig) > 0) {
              $maxVal = max(max($orig), 1);
          }
          echo '<hr class="my-4">';
          echo '<div class="results-row">';

      
          echo '<div class="result-card">';
          echo '<h6>Original Array</h6>';
          echo '<p>[' . implode(', ', $orig) . ']</p>';
          echo '</div>';

       
          echo '<div class="result-card">';
          echo '<h6>Sorted (' . htmlspecialchars($order) . ')</h6>';
          echo '<p>[' . implode(', ', $sorted) . ']</p>';
          echo '</div>';

          
          echo '<div class="result-card">';
          echo '<h6>Total Swaps</h6>';
          echo '<p style="font-size:1.5rem;color:#0d6efd;margin-top:6px;">' . $result['swaps'] . '</p>';
          echo '</div>';

          echo '</div>'; 

     
          echo '<div class="canvas-wrap">';

      
          echo '<div class="canvas-box">';
          echo '<div class="canvas-title">Original (visual)</div>';
          echo '<div class="bars">';
          foreach ($orig as $val) {
              $heightPercent = ($maxVal > 0) ? round(($val / $maxVal) * 100) : 10;
              
              $shade = 40 + intval(($val / max($maxVal,1)) * 120);
              $bg = "rgb({$shade},{$shade},{$shade})"; 
              echo '<div class="bar" title="'.htmlspecialchars($val).'" style="height:'.max($heightPercent,6).'%; background:linear-gradient(180deg, rgba(15,23,42,0.95), rgba(15,23,42,0.85));">';
              echo '<span class="bar-val">'.htmlspecialchars($val).'</span>';
              echo '</div>';
          }
          echo '</div></div>';

        
          echo '<div class="canvas-box">';
          echo '<div class="canvas-title">Sorted (visual)</div>';
          echo '<div class="bars">';
          foreach ($sorted as $val) {
              $heightPercent = ($maxVal > 0) ? round(($val / $maxVal) * 100) : 10;
              echo '<div class="bar" title="'.htmlspecialchars($val).'" style="height:'.max($heightPercent,6).'%; background:linear-gradient(180deg, #0d6efd, #0a58ca);">';
              echo '<span class="bar-val">'.htmlspecialchars($val).'</span>';
              echo '</div>';
          }
          echo '</div></div>';

          echo '</div>'; 
      }
      ?>

    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
