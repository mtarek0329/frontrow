<template>
    <nav class="navbar">
      <div class="navbar-container">
        <router-link to="/" class="navbar-brand">MovieApp</router-link>
  
        <ul class="navbar-menu" :class="{ active: isMenuOpen }">
          <li><router-link to="/" class="nav-link">Home</router-link></li>
          <li><router-link to="/movies" class="nav-link">MovieDetails</router-link></li>
          <li><router-link to="/ShowtimeBooking" class="nav-link">ShowtimeBooking</router-link></li>
          <li><router-link to="/Dashboard" class="nav-link">Dashboard</router-link></li>
          <li><router-link to="/Loginpage" class="nav-link">Login</router-link></li>
          <li><router-link to="/Registerpage" class="nav-link">Register</router-link></li>

        </ul>
  
        <!-- زر القائمة للهواتف -->
        <button class="menu-toggle" @click="toggleMenu">
          ☰
        </button>
      </div>
    </nav>
  </template>
  
  <script>
  export default {
    name: "NavBar",
    data() {
      return {
        isMenuOpen: false
      };
    },
    methods: {
      toggleMenu() {
        this.isMenuOpen = !this.isMenuOpen;
      }
    }
  };
  </script>
  
  <style scoped>
  .navbar {
    background-color: #2c3e50;
    color: white;
    padding: 10px 20px;
  }
  
  .navbar-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    margin: auto;
    flex-wrap: wrap;
  }
  
  .navbar-brand {
    font-size: 1.5rem;
    text-decoration: none;
    color: #ffffff;
    font-weight: bold;
  }
  
  .navbar-menu {
    display: flex;
    list-style: none;
    margin: 0;
    padding: 0;
    gap: 20px;
  }
  
  .navbar-menu li {
    display: inline-block;
  }
  
  .nav-link {
    text-decoration: none;
    color: white;
    padding: 8px 12px;
    border-radius: 4px;
    transition: background 0.3s;
  }
  
  .nav-link:hover {
    background: rgba(255, 255, 255, 0.1);
  }
  
  .menu-toggle {
    display: none;
    background: none;
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
  }
  
  /* استجابة للهواتف */
  @media (max-width: 768px) {
    .navbar-menu {
      position: absolute;
      top: 60px;
      left: 0;
      right: 0;
      background: #2c3e50;
      flex-direction: column;
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease-out;
    }
  
    .navbar-menu.active {
      max-height: 300px;
    }
  
    .menu-toggle {
      display: block;
    }
  }
  </style>