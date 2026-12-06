<?php
include "header.php";
include "connection.php";

if (isset($_SESSION["u"])) {

  $RecId = $_GET["recid"];
  $Recod_watclist_id = $_GET["logid"];

  // Fetch recording
  $RECODING_rs = Database::search("SELECT * FROM `recoding` WHERE `idrecoding` = '" . $RecId . "' ");
  $RECODING_data = $RECODING_rs->fetch_assoc();

  // Insert watch_time_duration start record
  Database::iud("INSERT INTO `watch_time_duration`(`watch_log_idwatch_log`, `time_start`) 
                   VALUES('" . $Recod_watclist_id . "', NOW())");
  $durationId = Database::$connection->insert_id;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Recording Player | Liquid Glass</title>
  <link href="css/bootstrap.css" rel="stylesheet">
  <link rel="icon" href="Resources/logo.png" />
  <style>
    /* 🎨 UI Definitions & Accent Colors */
    :root {
        --accent-color: #8b5cf6; /* Electric Violet */
        --glass-bg: rgba(255, 255, 255, 0.05);
        --glass-border: rgba(255, 255, 255, 0.1);
        --text-color: #ffffff;
        --body-bg: radial-gradient(circle at top right, #1e1b4b, #0f172a);
    }

    /* 🌗 Light Theme Adaptability */
    [data-bs-theme="light"] {
        --glass-bg: rgba(255, 255, 255, 0.6);
        --glass-border: rgba(0, 0, 0, 0.08);
        --text-color: #1f2937;
        --body-bg: radial-gradient(circle at top right, #f3f4f6, #e5e7eb);
    }

    body { 
        user-select: none; 
        background: var(--body-bg);
        min-height: 100vh;
        color: var(--text-color);
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        transition: background 0.4s ease;
    }

    /* 💎 Liquid Glass Container */
    .glass-player-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px) saturate(180%);
        -webkit-backdrop-filter: blur(20px) saturate(180%);
        border: 1px solid var(--glass-border);
        border-radius: 30px;
        padding: 40px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        margin-top: 50px;
    }

    .video-wrapper {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid var(--glass-border);
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }

    .watermark {
        position: absolute;
        top: 20px;
        left: 20px;
        opacity: 0.4;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        background: rgba(0, 0, 0, 0.6);
        padding: 6px 15px;
        border-radius: 50px;
        color: #ef4444;
        pointer-events: none;
        z-index: 10;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    /* 🔘 Liquid Controls Area */
    .custom-controls { 
        margin-top: 30px; 
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
        padding: 20px;
        background: rgba(0, 0, 0, 0.1);
        border-radius: 20px;
    }

    .btn-glass {
        background: rgba(139, 92, 246, 0.1);
        border: 1px solid var(--glass-border);
        color: var(--text-color);
        backdrop-filter: blur(5px);
        border-radius: 12px;
        padding: 10px 18px;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-size: 0.85rem;
    }

    .btn-glass:hover {
        background: var(--accent-color);
        color: white !important;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px -5px rgba(139, 92, 246, 0.5);
    }

    .btn-accent {
        background: var(--accent-color);
        border: none;
        color: white !important;
    }

    /* Video interaction fix */
    #ytplayer, #localvideo {
        pointer-events: none;
    }

    .player-title {
        font-weight: 800;
        background: linear-gradient(to right, #a78bfa, #8b5cf6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 25px;
    }
  </style>
</head>
<body oncontextmenu="return false;" onkeydown="return disableKeys(event);">

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-10">
        <div class="glass-player-card">
          <h2 class="text-center player-title"><?php echo htmlspecialchars($RECODING_data["title"]); ?></h2>

          <div class="ratio ratio-16x9 video-wrapper">
            <div class="watermark">🔒 Protected Content</div>
            <?php
            $url = $RECODING_data["recodingUrl"];
            if (strpos($url, "youtube.com") !== false || strpos($url, "youtu.be") !== false) {
                if (strpos($url, "youtu.be") !== false) {
                    $videoId = substr(parse_url($url, PHP_URL_PATH), 1);
                } else {
                    parse_str(parse_url($url, PHP_URL_QUERY), $queryParams);
                    $videoId = $queryParams['v'];
                }
                $embedUrl = "https://www.youtube.com/embed/" . $videoId . "?rel=0&modestbranding=1&controls=0&disablekb=1&autoplay=1&enablejsapi=1";
                echo '<iframe id="ytplayer" src="' . htmlspecialchars($embedUrl) . '" 
                        title="Recording player" frameborder="0"
                        allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>';
            } else {
                echo '<video id="localvideo" autoplay src="' . htmlspecialchars($url) . '" class="w-100"></video>';
            }
            ?>
          </div>

          <div class="custom-controls shadow-sm">
            <button class="btn btn-glass btn-accent" onclick="playVideo()">▶ Play</button>
            <button class="btn btn-glass" onclick="pauseVideo()">⏸ Pause</button>
            <div class="vr mx-1 opacity-25 d-none d-md-block"></div>
            <button class="btn btn-glass" onclick="skipBackward()">⏪ -5s</button>
            <button class="btn btn-glass" onclick="skipForward()">⏩ +5s</button>
            <div class="vr mx-1 opacity-25 d-none d-md-block"></div>
            <button class="btn btn-glass" onclick="changeSpeed(0.5)">0.5x</button>
            <button class="btn btn-glass" onclick="changeSpeed(1)">1x</button>
            <button class="btn btn-glass" onclick="changeSpeed(1.5)">1.5x</button>
            <button class="btn btn-glass" onclick="changeSpeed(2)">2x</button>
            <div class="w-100 d-md-none"></div> <button class="btn btn-glass text-warning border-warning border-opacity-25" onclick="increaseVolume()">🔊 Vol +</button>
            <button class="btn btn-glass text-warning border-warning border-opacity-25" onclick="decreaseVolume()">🔉 Vol -</button>
            <div class="vr mx-1 opacity-25 d-none d-md-block"></div>
            <button class="btn btn-glass" onclick="setResolution('480p')">480p</button>
            <button class="btn btn-glass" onclick="setResolution('720p')">720p</button>
            <button class="btn btn-glass" onclick="setResolution('1080p')">1080p</button>
            <button class="btn btn-danger rounded-pill px-4 ms-lg-3" onclick="goBack()">Exit</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include "footer.php"; ?>

  <script src="js/bootstrap.bundle.js"></script>
  <script>
    var player;
    var localVideo = document.getElementById('localvideo');
    var durationId = <?php echo json_encode($durationId); ?>;

    // YouTube API
    var tag = document.createElement('script');
    tag.src = "https://www.youtube.com/iframe_api";
    var firstScriptTag = document.getElementsByTagName('script')[0];
    firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

    function onYouTubeIframeAPIReady() {
      player = new YT.Player('ytplayer', {
        events: { 'onReady': onPlayerReady }
      });
    }
    function onPlayerReady(event) { event.target.playVideo(); }

    function playVideo() { if (player) player.playVideo(); if (localVideo) localVideo.play(); }
    function pauseVideo() { if (player) player.pauseVideo(); if (localVideo) localVideo.pause(); }
    function skipBackward() { if (player) player.seekTo(player.getCurrentTime() - 5, true); if (localVideo) localVideo.currentTime = Math.max(localVideo.currentTime - 5, 0); }
    function skipForward() { if (player) player.seekTo(player.getCurrentTime() + 5, true); if (localVideo) localVideo.currentTime = Math.min(localVideo.currentTime + 5, localVideo.duration); }
    function changeSpeed(speed) { if (player) player.setPlaybackRate(speed); if (localVideo) localVideo.playbackRate = speed; }
    function increaseVolume() { if (localVideo) localVideo.volume = Math.min(localVideo.volume + 0.1, 1); }
    function decreaseVolume() { if (localVideo) localVideo.volume = Math.max(localVideo.volume - 0.1, 0); }

    function setResolution(res) {
      if (localVideo) {
        var baseUrl = "<?php echo htmlspecialchars($url); ?>";
        if (res === '480p') localVideo.src = baseUrl.replace(".mp4", "_480p.mp4");
        if (res === '720p') localVideo.src = baseUrl.replace(".mp4", "_720p.mp4");
        if (res === '1080p') localVideo.src = baseUrl.replace(".mp4", "_1080p.mp4");
        localVideo.load();
        localVideo.play();
      }
    }

    function goBack() {
      navigator.sendBeacon("update_endTime.php", new URLSearchParams({ durationId: durationId }));
      window.location = 'paperdiscussinglist.php';
    }

    function endWatch() {
      navigator.sendBeacon("update_endTime.php", new URLSearchParams({ durationId: durationId }));
    }
    window.addEventListener("beforeunload", endWatch);

    function disableKeys(e) {
      var forbidden = ["PrintScreen"];
      if (forbidden.includes(e.key)) {
        alert("Screen capture is blocked!");
        return false;
      }
      if ((e.ctrlKey && (e.key === "s" || e.key === "u")) || e.key === "F12") {
        return false;
      }
    }
  </script>
</body>
</html>
<?php
} else {
  echo "<div class='vh-100 d-flex align-items-center justify-content-center'><p class='text-danger fw-bold h4'>Please Login First To Access Recordings.</p></div>";
}
?>