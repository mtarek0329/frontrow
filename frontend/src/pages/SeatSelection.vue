<template>
  <div class="seat-selection" dir="rtl">
    <!-- Header -->
    <div class="header">
      <h2>Select Your Seat</h2>
      <div class="status-indicators">
        <div class="status">
          <span class="dot available"></span>
          <span>Available</span>
        </div>
        <div class="status">
          <span class="dot occupied"></span>
          <span>Occupied</span>
        </div>
        <div class="status">
          <span class="dot selected"></span>
          <span>Selected</span>
        </div>
      </div>
    </div>

    <!-- Screen -->
    <div class="screen">Screen</div>

    <!-- Seat Map -->
    <div class="seats-container">
      <div v-for="(row, index) in seats" :key="index" class="row">
        <div class="row-label">{{ String.fromCharCode(65 + index) }}</div>
        <div
          v-for="seat in row"
          :key="seat.id"
          class="seat"
          :class="{
            available: seat.status === 'available',
            occupied: seat.status === 'occupied',
            selected: seat.status === 'selected'
          }"
          @click="toggleSeat(seat)"
        >
          {{ seat.number }}
        </div>
      </div>
    </div>

    <!-- Booking Info -->
    <div class="booking-info">
      <p>Show Date: {{ formattedDate }}</p>
      <p>Show Time: {{ formattedTime }}</p>
      <p>Cinema: {{ cinema }}</p>
      <p>Hall: {{ hall }}</p>
      <p>Selected Seats: {{ selectedSeats.join(', ') }}</p>
      <button @click="proceedToCheckout">Proceed to Checkout</button>
    </div>
  </div>
</template>

<script>
export default {
  name: "SeatSelection",
  props: ['cinema', 'date', 'time', 'hall'],
  data() {
    return {
      seats: [
        // Row A - 10 seats
        Array.from({ length: 10 }, (_, i) => ({
          id: i + 1,
          number: i + 1,
          status: 'available' // or 'occupied'/'selected'
        })),
        // Row B - 12 seats
        Array.from({ length: 12 }, (_, i) => ({
          id: i + 11,
          number: i + 1,
          status: 'available'
        })),
        // Row C - 14 seats
        Array.from({ length: 14 }, (_, i) => ({
          id: i + 23,
          number: i + 1,
          status: 'available'
        }))
      ],
      selectedSeats: []
    };
  },
  computed: {
    formattedDate() {
      return new Date(this.date).toLocaleDateString('en-GB');
    },
    formattedTime() {
      return new Date(`2024-01-01T${this.time}`).toLocaleTimeString('en-GB', {
        hour: 'numeric',
        minute: 'numeric'
      });
    }
  },
  methods: {
    toggleSeat(seat) {
      if (seat.status === 'occupied') return;

      const index = this.selectedSeats.indexOf(seat.id);
      if (index === -1) {
        this.selectedSeats.push(seat.id);
        seat.status = 'selected';
      } else {
        this.selectedSeats.splice(index, 1);
        seat.status = 'available';
      }
    },
    proceedToCheckout() {
      if (this.selectedSeats.length === 0) {
        alert('Please select a seat before proceeding');
        return;
      }

      console.log('Selected Seats:', this.selectedSeats);
      // Logic to proceed to checkout can be added here
    }
  }
};
</script>

<style scoped>
.seat-selection {
  font-family: Arial, sans-serif;
  background: #f9f9f9;
  color: #333;
  padding: 40px 20px;
  max-width: 800px;
  margin: auto;
}

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
}

.status-indicators {
  display: flex;
  gap: 20px;
}

.status {
  display: flex;
  align-items: center;
  font-size: 14px;
}

.dot {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  display: inline-block;
  margin-right: 5px;
}

.available { background: #fff; border: 1px solid #ccc; }
.occupied { background: #ccc; border: 1px solid #aaa; }
.selected { background: #007bff; color: white; border: 1px solid #007bff; }

.screen {
  width: 100%;
  height: 40px;
  background: #333;
  color: white;
  text-align: center;
  line-height: 40px;
  margin: 30px 0;
  font-weight: bold;
  border-radius: 20px;
}

.seats-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(30px, 1fr));
  gap: 10px;
  padding: 20px;
  background: #fff;
  border: 1px solid #ddd;
  border-radius: 10px;
  margin-bottom: 30px;
}

.row {
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 10px;
}

.row-label {
  width: 30px;
  text-align: center;
  margin-right: 10px;
  font-weight: bold;
  color: #555;
}

.seat {
  width: 30px;
  height: 30px;
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
  cursor: pointer;
  transition: transform 0.3s ease;
  border: 1px solid #ccc;
  font-size: 12px;
}

.seat:hover:not(.occupied) {
  transform: scale(1.1);
}

.booking-info {
  background: #fff;
  padding: 20px;
  border: 1px solid #ddd;
  border-radius: 10px;
  margin-top: 20px;
}

.booking-info p {
  margin: 8px 0;
  font-size: 14px;
}

.booking-info button {
  background: #007bff;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 5px;
  cursor: pointer;
  float: right;
  margin-top: 20px;
}
</style>
