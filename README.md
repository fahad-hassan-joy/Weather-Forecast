<div align="center">

# 🌤️ Weather Forecast & Air Quality Web App

**Real-time weather intelligence, atmospheric animations, and a live 64-district report for Bangladesh.**

![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Open-Meteo](https://img.shields.io/badge/API-Open--Meteo-38BDF8?style=for-the-badge)

*No API key required · Fast cached responses · Responsive glassmorphism UI*

</div>

---

## ✨ Highlights at a Glance

> Designed to pair **real-world meteorological & air-quality data** with **smooth UI motion**—giving users both instant daily answers and a full live report across all **64 districts of Bangladesh**.

* **🌍 64 Districts + Global Search:** Instant autocomplete for all 64 districts of Bangladesh (grouped by division with common spelling aliases), world city geocoding, and one-click **browser geolocation**.
* **📊 Interactive 64-District Live Report:** Filter by division or district name, sort by any metric, view live summary cards (average, hottest, coolest, humidity, wind, active rain, worst AQI), auto-refresh every 5 minutes, and **export to PDF**.
* **💨 Air Quality Index (AQI):** Live US AQI badge, color-coded health bar, actionable guidance, and breakdown of **PM2.5**, **PM10**, **Ozone**, and **NO₂**.
* **📈 24-Hour Temperature Wave & 3-Day Outlook:** Smooth SVG temperature wave curve alongside a 3-day forecast with high/low temperature bars, humidity ring, and UV index indicator.
* **🌡️ Instant Unit Toggle:** Seamless switch between **°C / km/h** and **°F / mph**.
* **⚡ Smart Caching:** File-based response caching (`sys_get_temp_dir()`) reduces repeated external requests and keeps page loads snappy.

---

## 🎬 Transitions & Atmospheric Animations

The interface uses layered motion to make weather states feel alive while respecting `prefers-reduced-motion`:

| Layer | What Happens on Screen |
| :--- | :--- |
| **Page & Theme Transitions** | Async page navigation (`fetch` + `DOMParser` + `history.pushState`) with a top progress bar (`#loadbar`), blur-to-sharp staggered `.reveal` entrances, smooth exit transitions, and animated CSS color variables (`--a`, `--b`, `--tone`) across `clear`, `cloudy`, `rain`, `storm`, `snow`, `fog`, and `night`. |
| **Data Motion** | Eased count-up numbers (`.cnt`), animated SVG stroke rings, UV slider travel, and a self-drawing 24-hour SVG temperature wave. |
| **Weather & Hero Visuals** | Desktop pointer parallax, WebGL volumetric cloud rendering (with SVG fallback), periodic lightning flashes with cloud glow during storms/heavy showers, twinkling night stars, and a 2D `<canvas>` rain, glass-droplet, and snow layer. |

---

## 📸 Preview

> *Tip: Add screenshots or a short screen recording here so reviewers can see the glassmorphism UI, wave chart, and 64-district report immediately.*

* **Main Forecast View:** `<!-- ![Main Forecast View](screenshots/main-view.png) -->`
* **64-District Live Report & PDF Export:** `<!-- ![64-District Live Report](screenshots/district-report.png) -->`

---

## 🗂️ Project Structure

```text
├── index.php    # Core PHP controller, Open-Meteo & AQI fetchers, caching, UI & interactivity
├── style.css    # Standalone theme variables, grid layout, and responsive styling
├── script.js    # Standalone client script for live clock, geolocation, and canvas weather effects
└── README.md    # Project documentation
