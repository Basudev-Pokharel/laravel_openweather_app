# 🌦️ Laravel Weather App

A simple **Laravel-based Weather Application** that fetches real-time weather data from the **OpenWeather API**.  
Users can enter a city name, and the app displays the weather details in a neat, styled table.

---

## 🧩 Features

-   Fetches live weather data using the **OpenWeather API**
-   Displays results in a responsive **HTML table**
-   Uses **Service Objects** to keep controller logic clean and organized
-   Styled with custom **CSS** from `public/css` for a modern and minimal look
-   Includes a city input form with dynamic results display

---

## 🧠 How It Works

1. The user enters a city name in the input field.
2. The app calls a dedicated **Service (`CallApiService`)** that handles API communication.
3. The service fetches the data from OpenWeather and returns it to the controller.
4. The controller passes the data to the view, which displays it in a styled table.

---

## 📸 Preview

<div align="center">
  <img src="public/images/weather.png" alt="Weather App Screenshot" width="80%" />
</div>

---

## 🧑‍💻 Built With

-   **Laravel 10+**
-   **PHP 8+**
-   **OpenWeather API**
-   **Custom CSS (from `public/css`)**

---

## ✨ Highlights

-   Clean MVC architecture
-   Service-based API integration
-   Minimal UI with clear weather data presentation

---
