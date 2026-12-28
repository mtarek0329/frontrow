<template>
  <div class="home">
    <!-- Hero Section -->
    <section class="hero">
      <div class="overlay"></div>
      <div class="hero-content">
        <div class="hero-text">
          <h1>Welcome to the World of Cinema</h1>
          <p>Discover the latest movies, reviews, and showtimes</p>
          <router-link to="/movies" class="btn-primary">Explore Movies</router-link>
        </div>
      </div>
    </section>

    <!-- Now Playing Movies -->
    <section class="section">
      <div class="section-header">
        <img src="@/assets/Now playing.jpg" alt="Now Playing" class="now-playing-img">
        <h2 class="section-title">Now Playing in Cinemas</h2>
      </div>
      <div class="movie-grid">
        <div v-for="movie in nowPlaying" :key="movie.id" class="movie-card">
          <div class="movie-info">
            <h3>{{ movie.title }}</h3>
            <p>Rating: ⭐ {{ movie.vote_average }} / 10</p>
            <p>Release Date: {{ movie.release_date }}</p>
            <router-link :to="`/movie/${movie.id}`" class="btn-details">View Details</router-link>
          </div>
        </div>
      </div>
    </section>

    <!-- Upcoming Movies -->
    <section class="section-alt">
      <h2 class="section-title">Upcoming Movies</h2>
      <div class="slider-container">
        <button class="slider-btn prev" @click="slide(-1)"></button>
        <div class="movie-slider" :style="{ transform: `translateX(${currentSlide * -300}px)` }">
          <div v-for="movie in upcoming" :key="movie.id" class="movie-card">
            <img :src="`https://image.tmdb.org/t/p/w500/${movie.poster_path}`" :alt="movie.title" class="poster">
            <div class="movie-datails">
              <h3>{{ movie.title }}</h3>
              <p>Rating: ⭐ {{ movie.vote_average }} / 10</p>
              <p>Release Date: {{ movie.release_date }}</p>
              <router-link :to="'/movie/' + movie.id" class="btn-details">View Details</router-link>
            </div>
          </div>
        </div>
        <button class="slider-btn next" @click="slide(1)">></button>
      </div>
    </section>
  </div>
</template>


<script>
export default {
  name: "HomePage",
  data() {
    return {
      nowPlaying: [],
      upcoming: [],
      currentSlide: 0,
      slideInterval: null,
      loading: true,
      error: null
    };
  },
  methods: {
    // Slide function for movie slider
    slide(direction) {
      this.currentSlide += direction;
      const maxSlide = Math.max(0, this.upcoming.length - 4);
      this.currentSlide = Math.min(Math.max(0, this.currentSlide), maxSlide);
    },

    // Fetch movies from TMDb API
    async fetchMovies() {
      const API_KEY = process.env.VUE_APP_TMDB_API_KEY;
      const BASE_URL = "https://api.themoviedb.org/3";

      try {
        // Fetch now playing movies
        const nowPlayingRes = await fetch(
          `${BASE_URL}/movie/now_playing?api_key=${API_KEY}&language=en-US&page=1`
        );
        
        if (!nowPlayingRes.ok) throw new Error("Failed to load now playing movies");

        const nowPlayingData = await nowPlayingRes.json();
        this.nowPlaying = nowPlayingData.results || [];

        // Fetch upcoming movies
        const upcomingRes = await fetch(
          `${BASE_URL}/movie/upcoming?api_key=${API_KEY}&language=en-US&page=1`
        );

        if (!upcomingRes.ok) throw new Error("Failed to load upcoming movies");

        const upcomingData = await upcomingRes.json();
        this.upcoming = upcomingData.results || [];

      } catch (error) {
        console.error("Error fetching movies:", error);
        this.nowPlaying = [];
        this.upcoming = [];
        this.error = "Sorry, failed to load movies. Please check your internet connection or try again later.";
      } finally {
        this.loading = false;
      }
    }
  },
  mounted() {
    // Load movie data
    this.fetchMovies();

    // Start auto-sliding for upcoming movies
    if (this.upcoming.length > 0) {
      this.slideInterval = setInterval(() => this.slide(1), 3000);
    }
  },
  beforeUnmount() {
    // Stop auto-sliding
    if (this.slideInterval) {
      clearInterval(this.slideInterval);
    }
  }
};
</script>

<style scoped >
/* General Styles */
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  
}

/* Hero Section */
.hero {
  position: relative;
  background: url('@/assets/image.png') center/cover no-repeat;
  color: white;
  text-align: center;
  padding: 120px 20px 80px;
  height: 90vh;
  overflow: hidden;
  animation: fadeIn 2.5s ease-in-out;
  border: 1px solid #ccc; 
  border-radius: 6px;      
  padding: 4px; 
  background-color: white;
  margin: 0 auto;
}

.hero .overlay {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  z-index: 1;
}

.hero h1 {
  font-size: 3rem;
  margin-bottom: 20px;
  z-index: 2;
  position: relative;
}

.hero p {
  font-size: 1.2rem;
  margin-bottom: 30px;
  z-index: 2;
  position: relative;
}

.hero-image {
  width: 100%;
  max-width: 100%; 
  height: auto; 
  border-radius: 10px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
  display: block;
  margin: 0 auto; 
  object-fit: contain;
  transform: scale(0.9);
  transition: transform 0.3s ease;
}

.hero-content {
  padding: 50px 0; /* هامش أعلى وأسفل */
}

.btn-primary {
  display: inline-block;
  padding: 12px 25px;
  background-color: #e62117;
  color: white;
  border-radius: 30px;
  text-decoration: none;
  font-weight: bold;
  transition: all 0.3s ease;
  z-index: 2;
  position: relative;
}

.btn-primary:hover {
  background-color: #c01c13;
  transform: scale(1.05);
}

/* Movie Sections */
.section {
  max-width: 1000px;
  margin: 0 auto 40px;
  border: 5px solid white; /* إطار أكبر */
  border-radius: 12px;
  padding: 20px;
  background-color: white;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
  text-align: center;
}

.section-alt {
  background-color: #f0f0f0;
}

.section-title {
  text-align: center;
  font-size: 2rem;
  margin-bottom: 20px;
  color: #2c3e50;
  position: relative;
  z-index: 1;
}

.section-title::after {
  content: '';
  width: 60px;
  height: 3px;
  background: #e62117;
  display: block;
  margin: 10px auto 0;
}

.now-playing-img {
  display: block;
  max-width: 100%;
  height: auto;
  margin: 0 auto 15px;
  border-radius: 8px;
}

.now-playing-img:hover {
  transform: scale(1.03);
}

/* Movie Grid */
.movie-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 30px;
  max-width: 1200px;
  margin: 0 auto;
}

/* Movie Card */
.movie-card {
  background: white;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease;
  text-align: center;
}

.movie-card:hover {
  transform: translateY(-5px);
}

.movie-card img.poster {
  width: 100% !important; 
  max-height: 60px !important; 
  display: block;
  margin: 0 auto;
  object-fit: contain !important;
  transition: transform 0.5s ease;
}


.movie-card:hover .poster {
  transform: scale(1.1);
}

.movie-info {
  padding: 20px;
}

.movie-info h3 {
  margin: 0 0 10px;
  font-size: 1.2rem;
  color: #2c3e50;
}

.movie-info p {
  margin: 5px 0;
  font-size: 0.95rem;
  color: #555;
}

.btn-details {
  display: inline-block;
  margin-top: 15px;
  padding: 8px 16px;
  background-color: #2c3e50;
  color: white;
  text-decoration: none;
  border-radius: 25px;
  transition: all 0.3s ease;
}

.btn-details:hover {
  background-color: #34495e;
  transform: scale(1.05);
}

/* Animations */
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

/* Responsive Design */
@media (max-width: 768px) {
  .hero h1 {
    font-size: 2rem;
  }

  .section-title {
    font-size: 1.5rem;
  }

  .movie-card .poster {
    height: 220px;
  }

}
</style>