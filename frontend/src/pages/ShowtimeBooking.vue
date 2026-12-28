<template>
  <div class="showtime-booking" dir="rtl">
    <!-- Movie Image -->
    <div class="content-container">
      <div class="movie-poster">
        <img src="@/assets/Spider-Man.jpg" alt="Spider-Man Movie" class="now-playing-img">
        <div class="movie-details">
          <span class="age-rating">12+</span>
          <span class="price">EGP</span>
          <button class="book-button" @click="navigateToSeats">Book & Pay</button>
        </div>
      </div>

      <!-- Showtime selection form -->
      <form class="booking-form">
        <h3>Spider-Man Movie</h3>
        <div class="form-group">
          <select v-model="selectedCinema" class="custom-select">
            <option disabled value="">Select Cinema</option>
            <option value="cinema1">Nozha Cinema</option>
            <option value="cinema2">Maadi Cinema</option>
          </select>
          <i class="fas fa-map-marker-alt"></i>
        </div>

        <div class="form-group">
          <select v-model="selectedDate" class="custom-select">
            <option disabled value="">Select Date</option>
            <option value="2024-05-15">15 May</option>
            <option value="2024-05-16">16 May</option>
          </select>
          <i class="fas fa-calendar-alt"></i>
        </div>

        <div class="form-group">
          <select v-model="selectedTime" class="custom-select">
            <option disabled value="">Select Time</option>
            <option value="18:00">6:00 PM</option>
            <option value="20:30">8:30 PM</option>
          </select>
          <i class="fas fa-clock"></i>
        </div>

        <div class="form-group">
          <select v-model="selectedHall" class="custom-select">
            <option disabled value="">Select Hall</option>
            <option value="hallA">Hall A</option>
            <option value="hallB">Hall B</option>
          </select>
          <i class="fas fa-theater-masks"></i>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
export default {
  name: "ShowtimeBooking",
  data() {
    return {
      selectedCinema: '',
      selectedDate: '',
      selectedTime: '',
      selectedHall: ''
    };
  },
  methods: {
    navigateToSeats() {
      // Check that all fields are filled
      if (
        this.selectedCinema &&
        this.selectedDate &&
        this.selectedTime &&
        this.selectedHall
      ) {
        // Navigate to SeatSelection page with data
        this.$router.push({
          name: 'SeatSelection',
          params: {
            cinema: this.selectedCinema,
            date: this.selectedDate,
            time: this.selectedTime,
            hall: this.selectedHall
          }
        });
      } else {
        alert('Please select all options before continuing');
      }
    }
  }
};
</script>

<style scoped>
.showtime-booking {
  font-family: Arial, sans-serif;
  padding: 20px;
}

.content-container {
  display: flex;
  gap: 20px;
}

.movie-poster {
  width: 30%;
  position: relative;
}

.movie-poster img {
  width: 100%;
  height: auto;
  border-radius: 5px;
}

.movie-details {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  padding: 10px;
  background: rgba(0,0,0,0.5);
  color: white;
  text-align: center;
}

.age-rating {
  background: #ffcc00;
  padding: 2px 5px;
  border-radius: 3px;
  margin-right: 5px;
}

.price {
  border: 1px solid white;
  padding: 2px 5px;
  border-radius: 3px;
}

.book-button {
  background: #007bff;
  color: white;
  border: none;
  padding: 5px 10px;
  border-radius: 3px;
  margin-top: 10px;
  cursor: pointer;
}

.booking-form {
  width: 70%;
  padding: 20px;
  border: 1px solid #ddd;
  border-radius: 5px;
}

.form-group {
  margin-bottom: 15px;
  position: relative;
}

.custom-select {
  width: 100%;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 3px;
  appearance: none;
  background: url('data:image/svg+xml;charset=utf8,%3Csvg xmlns="http://www.w3.org/2000/svg" fill="%23343a40" viewBox="0 0 4 5"%3E%3Cpath d="M2 0L0 2h4zm0 5L0 3h4z"%3E%3C/svg%3E') no-repeat right 0.7em center/8px 10px;
  background-color: white;
  direction: ltr;
}

.custom-select:focus {
  outline: none;
  border-color: #007bff;
}

.form-group i {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  color: #999;
}
</style>
