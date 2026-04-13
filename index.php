<!DOCTYPE html>
<html>
<head>
  <title>Blood Donation System</title>
  <style>
    body, html {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      height: 100%;
    }

    video.bg-video {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: -1;
    }

    .overlay {
      background-color: rgba(144, 116, 116, 0.9);
      min-height: 100vh;
    }

    .topbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 30px;
  background-color: #2c3e50; /* New top bar color */
  color: white;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
.topbar h1 {
  color: white;
}


    .topbar .buttons {
      display: flex;
      gap: 10px;
    }

    .topbar .buttons a button {
      background-color: #d9534f;
      color: white;
      border: none;
      padding: 8px 15px;
      border-radius: 4px;
      cursor: pointer;
    }

    .content {
      color:white;
      text-align: center;
      padding: 50px 20px;
    }

    .content img {
      width: 400px;
      max-width: 90%;
      border-radius: 10px;
    }
  </style>
</head>
<body>

  <!-- Background video -->
  <video class="bg-video" autoplay muted loop>
    <source src="videos/blood.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>

  <!-- Overlay content -->
  <div class="overlay">
    <div class="topbar">
      <h1>Blood Donation System</h1>
      <div class="buttons">
        <a href="register.php"><button>Register</button></a>
        <a href="search.php"><button>Search</button></a>
      </div>
    </div>

    <div class="content">
      <h2>Save Lives, Donate Blood!</h2>
      <p>Your blood can give someone another chance at life.</p>
      <img src="images/life.jpg" alt="Blood Donation">
    </div>
  </div>

</body>
</html>
