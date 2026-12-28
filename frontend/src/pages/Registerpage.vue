<template>
    <div class="register-page">
      <div class="register-card">
        <h1>Register</h1>
        <form @submit.prevent="handleRegister">
          <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" v-model="name" required />
          </div>
  
          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" v-model="email" required />
          </div>
  
          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" v-model="password" required />
          </div>
  
          <button class="btn-register" type="submit">Create Account</button>
  
          <p v-if="error" class="error-msg">{{ error }}</p>
          <p v-if="success" class="success-msg">{{ success }}</p>
        </form>
      </div>
    </div>
  </template>
  
  <script>
  export default {
    name: "RegisterPage",
    data() {
      return {
        name: "",
        email: "",
        password: "",
        error: null,
        success: null,
      };
    },
    methods: {
      handleRegister() {
        if (!this.name || !this.email || !this.password) {
          this.error = "Please fill in all fields.";
          this.success = null;
          return;
        }
  
        // Fake success for demo – replace with actual API call
        this.error = null;
        this.success = "Registration successful! Redirecting to login...";
  
        setTimeout(() => {
          this.$router.push("/login");
        }, 2000);
      }
    }
  };
  </script>
  
  <style scoped>
  .register-page {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(to right, #2c3e50, #34495e);
    font-family: 'Segoe UI', sans-serif;
    color: #fff;
  }
  
  .register-card {
    background: #fff;
    color: #2c3e50;
    padding: 40px 30px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    width: 100%;
    max-width: 400px;
    text-align: center;
  }
  
  .register-card h1 {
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
  
  .btn-register {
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
  
  .btn-register:hover {
    background-color: #c01c13;
  }
  
  .error-msg {
    color: #e74c3c;
    margin-top: 15px;
  }
  
  .success-msg {
    color: #27ae60;
    margin-top: 15px;
  }
  </style>
  