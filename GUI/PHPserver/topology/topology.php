<!DOCTYPE html>
<html>
<head>
<title>Topology</title>
<meta charset="utf-8"/>
<link rel="stylesheet" href="style.css">
<!-- CSS only -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
<!-- JavaScript Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<!-- AnyChart -->

<script src="https://cdn.anychart.com/releases/8.11.0/js/anychart-core.min.js"></script>
<script src="https://cdn.anychart.com/releases/8.11.0/js/anychart-graph.min.js"></script>
<script src="https://cdn.anychart.com/releases/8.11.0/js/anychart-data-adapter.min.js"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-light">
        <div class="container-fluid">
          <a class="navbar-brand" href="../index.php">SCADA Simulation</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="../adminPanel/adminpanel.php">Quick Overview</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Topology</a>
              </li>
            </ul>
          </div>
        </div>
      </nav>
      <?php
      $allowed_actions = ['disconnectDSS1', 'disconnectDSS2', 'connectDSS1', 'connectDSS2'];
      if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
        $action = $_POST['action'];
        if (in_array($action, $allowed_actions, true)) {
          $scripts = [
            'disconnectDSS1' => __DIR__ . '/disconnect_DSS1.sh',
            'disconnectDSS2' => __DIR__ . '/disconnect_DSS2.sh',
            'connectDSS1'    => __DIR__ . '/connect_DSS1.sh',
            'connectDSS2'    => __DIR__ . '/connect_DSS2.sh',
          ];
          $script = escapeshellarg($scripts[$action]);
          exec("sudo " . $script);
        }
      }
      ?>
    <div id="container">
    </div>
    <div id="card_container">
      <div class="card col-1" style="width: 18rem;">
        <div class="card-body">
          <h5 class="card-title">DSS1 Control</h5>
          <p class="card-text">Connection control to the secondary substation 1. </p>
          <form method="POST" style="display:inline"><input type="hidden" name="action" value="connectDSS1"><button type="submit" class="btn btn-primary" id="btn-connect-1">Connect</button></form>
          <form method="POST" style="display:inline"><input type="hidden" name="action" value="disconnectDSS1"><button type="submit" class="btn btn-primary" id="btn-disconnect-1">Disconnect</button></form>
        </div>
      </div>
      <div class="card col-2" style="width: 18rem;">
        <div class="card-body">
          <h5 class="card-title">DSS2 Control</h5>
          <p class="card-text">Connection control to the secondary substation 2.</p>
          <form method="POST" style="display:inline"><input type="hidden" name="action" value="connectDSS2"><button type="submit" class="btn btn-primary" id="btn-connect-2">Connect</button></form>
          <form method="POST" style="display:inline"><input type="hidden" name="action" value="disconnectDSS2"><button type="submit" class="btn btn-primary" id="btn-disconnect-2">Disconnect</button></form>
        </div>
      </div>
    </div>
    <script src="topology.js"></script>
    
</body>
</html>