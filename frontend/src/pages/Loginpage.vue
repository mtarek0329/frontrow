<template>
    <div class="login-page">
      <div class="login-card">
        <h1>Login</h1>
        <form @submit.prevent="handleLogin">
          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" v-model="email" required />
          </div>
  
          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" v-model="password" required />
          </div>
  
          <button class="btn-login" type="submit">Login</button>
  
          <p v-if="error" class="error-msg">{{ error }}</p>
        </form>
      </div>
    </div>
  </template>
  
  <script>
  export default {
    name: "LoginPage",
    data() {
      return {
        email: "",
        password: "",
        error: null
      };
    },
    methods: {
      handleLogin() {
        // Simulated login check
        if (this.email === "admin@example.com" && this.password === "password") {
          this.error = null;
          // Redirect to dashboard or main page
          this.$router.push("/dashboard");
        } else {
          this.error = "Invalid email or password.";
        }
      }
    }
  };
  </script>
  
  <style scoped>
  .login-page {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(to right, #2c3e50, #34495e);
    color: #fff;
    font-family: 'Segoe UI', sans-serif;
  }
  
  .login-card {
    background: #fff;
    color: #2c3e50;
    padding: 40px 30px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    width: 100%;
    max-width: 400px;
    text-align: center;
  }
  
  .login-card h1 {
    margin-bottom: 25px;
    font-size: 2rem;
  }
  
  .form-group {
    margin-bottom: 20px;
    text-align: left;
  }
  
  label {
    display: block;
    margin-bottom: 6px;
    font-weight: bold;
  }
  
  input {
    width: 100%;
    padding: 10px;
    border: 2px solid #e0e0e0;
    border-radius: 6px;
    font-size: 1rem;
  }
  
  .btn-login {
    width: 100%;
    padding: 12px;
    background-color: #e62117;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }
  
  .btn-login:hover {
    background-color: #c01c13;
  }
  
  .error-msg {
    color: #e74c3c;
    margin-top: 15px;
  }
  </style>
  