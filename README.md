<h1 align="center">🌤️ Weather Forecast &amp; Air Quality Web App</h1>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript" />
  <img src="https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5" />
  <img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3" />
  <img src="https://img.shields.io/badge/WebGL-990000?style=for-the-badge&logo=webgl&logoColor=white" alt="WebGL" />
  <img src="https://img.shields.io/badge/SVG-FFB13B?style=for-the-badge&logo=svg&logoColor=black" alt="SVG" />
  <img src="https://img.shields.io/badge/Open--Meteo-API-0A7CFF?style=for-the-badge" alt="Open-Meteo API" />
</p>

<p align="center">
  <strong>Real-time weather intelligence, atmospheric animations, and live reports (64 Bangladesh districts &amp; global) with PDF export.</strong>
</p>

<p align="center">
  <em>No API key required · Fast cached responses · Responsive glassmorphism UI</em>
</p>

---

## ✨ Highlights at a Glance

> Designed to pair **real-world meteorological & air-quality data** with **smooth UI motion**, giving users both instant daily answers and live district or global reports.

- **🌍 64 Districts + Global Search:** Instant autocomplete for all 64 districts of Bangladesh (grouped by division with common spelling aliases), world city geocoding, and one-click **browser geolocation**.
- **📊 Bangladesh 64-District & Global Live Reports:** Filter by division (for Bangladesh) or search by district/city name, switch countries/cities, sort by any metric, and view live summary cards (average temperature, hottest, coolest, most humid, windiest, active rain, and worst AQI). Reports auto-refresh every 5 minutes and can be **exported to PDF**.
- **💨 Air Quality Index (AQI):** Live US AQI badge, color-coded health bar, actionable guidance, and a breakdown of **PM2.5**, **PM10**, **Ozone**, and **NO₂**.
- **📈 24-Hour Temperature Wave & 3-Day Outlook:** Smooth SVG temperature wave curve alongside a 3-day forecast with high/low temperature bars, humidity ring, and UV index indicator.
- **🌡️ Instant Unit Toggle:** Seamless switch between **°C / km/h** and **°F / mph**.
- **⚡ Smart Caching:** File-based response caching (`sys_get_temp_dir()`) reduces repeated external requests and keeps page loads snappy.

---
![Weather Forecast UI](screenshotsweather-ui.png.png)
## 🎬 Transitions & Atmospheric Animations

The interface uses layered motion to make weather states feel alive while respecting `prefers-reduced-motion`:

| Layer | What Happens on Screen |
| :--- | :--- |
| **Page & Theme Transitions** | Async page navigation (`fetch` + `DOMParser` + `history.pushState`) with a top progress bar (`#loadbar`), blur-to-sharp staggered `.reveal` entrances, smooth exit transitions, and animated CSS color variables (`--a`, `--b`, `--tone`) across `clear`, `cloudy`, `rain`, `storm`, `snow`, `fog`, and `night`. |
| **Data Motion** | Eased count-up numbers (`.cnt`), animated SVG stroke rings, UV slider travel, and a self-drawing 24-hour SVG temperature wave. |
| **Weather & Hero Visuals** | Desktop pointer parallax, WebGL volumetric cloud rendering (with SVG fallback), periodic lightning flashes with cloud glow during storms/heavy showers, twinkling night stars, and a 2D `<canvas>` rain, glass-droplet, and snow layer. |

---
![Weather Forecast UI](screenshotsweather-ui.png1.png)
## 🗂️ Project Structure

```text
├── index.php    # Core PHP controller, Open-Meteo & AQI fetchers, caching, UI & interactivity
├── style.css    # Standalone theme variables, grid layout, and responsive styling
├── script.js    # Standalone client script for live clock, geolocation, and canvas weather effects
└── README.md    # Project documentation
```

---

## 🚀 How to Run & View (For Evaluators / Professor)

Since this project uses **PHP (`index.php`)** to fetch real-time weather, air quality, and district/global report data from external APIs, **GitHub Pages cannot run the application**. GitHub Pages only displays the README documentation and other static files.

To view and run the fully functional application, follow either of these methods:

### 1. Run Locally with PHP (Recommended)

1. Install a local PHP development environment such as [XAMPP](https://www.apachefriends.org/) or [Laragon](https://laragon.org/).
2. Copy the project files (`index.php`, `script.js`, and `style.css`) into your local server directory:
   - **XAMPP:** `htdocs/weather-forecast/`
   - **Laragon:** `www/weather-forecast/`
3. Start **Apache** from the XAMPP or Laragon control panel.
4. Open your browser and visit:

   `http://localhost/weather-forecast/`

5. The application will load and retrieve real-time weather and air-quality data.

### 2. Deploy on a PHP-Enabled Web Server

You can also host the application online using any web hosting provider that supports **PHP 7.4+**.

1. Upload `index.php`, `script.js`, and `style.css` to your web hosting directory.
2. Make sure PHP and either **cURL** or `allow_url_fopen` are enabled on the server.
3. Ensure the server has permission to write temporary cache files using `sys_get_temp_dir()`.
4. Open your hosted website URL to access the live application.

---

## ⚙️ Requirements

- PHP 7.4 or higher
- Apache or another PHP-compatible web server
- cURL or `allow_url_fopen` enabled
- Internet connection for live weather and air-quality data
- Modern web browser (Chrome, Firefox, Edge, or Safari)

> **Note:** No API key is required. Weather and air-quality information is retrieved from supported external data providers. GitHub Pages can be used to showcase this README, but a PHP-enabled server is required to run the actual application.
