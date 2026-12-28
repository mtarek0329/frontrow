<template>
    <div class="dashboard-page">
      <!-- Page Title -->
      <div class="dashboard-header">
        <h1>Dashboard</h1>
        <p>Welcome to your movie booking dashboard</p>
      </div>
  
      <!-- Summary Cards -->
      <div class="summary-cards">
        <div class="card">
          <h2>Total Movies</h2>
          <p>{{ stats.totalMovies }}</p>
        </div>
        <div class="card">
          <h2>Total Bookings</h2>
          <p>{{ stats.totalBookings }}</p>
        </div>
        <div class="card">
          <h2>Users</h2>
          <p>{{ stats.totalUsers }}</p>
        </div>
      </div>
  
      <!-- Recent Bookings Table -->
      <div class="recent-bookings">
        <h2>Recent Bookings</h2>
        <table>
          <thead>
            <tr>
              <th>Movie</th>
              <th>Cinema</th>
              <th>Date</th>
              <th>Time</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(booking, index) in recentBookings" :key="index">
              <td>{{ booking.movie }}</td>
              <td>{{ booking.cinema }}</td>
              <td>{{ booking.date }}</td>
              <td>{{ booking.time }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </template>
  
  <script>
  export default {
    name: "DashboardPage",
    data() {
      return {
        stats: {
          totalMovies: 12,
          totalBookings: 45,
          totalUsers: 18,
        },
        recentBookings: [
          { movie: "Oppenheimer", cinema: "Nile Cinema", date: "2025-04-05", time: "17:00" },
          { movie: "Dune Part 2", cinema: "Egypt Cinema", date: "2025-04-04", time: "20:00" },
          { movie: "Interstellar", cinema: "Alex Mall", date: "2025-04-03", time: "19:30" }
        ]
      };
    }
  };
  </script>
  
  <style scoped>
  .dashboard-page {
    font-family: 'Segoe UI', sans-serif;
    padding: 40px 20px;
    max-width: 1000px;
    margin: auto;
  }
  
  .dashboard-header {
    text-align: center;
    margin-bottom: 40px;
  }
  
  .dashboard-header h1 {
    font-size: 2.5rem;
    margin-bottom: 10px;
  }
  
  .summary-cards {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
    margin-bottom: 40px;
  }
  
  .card {
    background-color: #ffffff;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    padding: 20px;
    width: 250px;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
  }
  
  .card h2 {
    font-size: 1.2rem;
    color: #2c3e50;
    margin-bottom: 10px;
  }
  
  .card p {
    font-size: 1.5rem;
    font-weight: bold;
    color: #e62117;
  }
  
  .recent-bookings h2 {
    font-size: 1.8rem;
    margin-bottom: 20px;
    color: #2c3e50;
  }
  
  table {
    width: 100%;
    border-collapse: collapse;
  }
  
  thead {
    background-color: #f0f0f0;
  }
  
  th, td {
    padding: 12px 15px;
    border: 1px solid #ddd;
    text-align: left;
  }
  
  tbody tr:hover {
    background-color: #f9f9f9;
  }
  </style>
  