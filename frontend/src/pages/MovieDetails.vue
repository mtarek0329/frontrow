<template>
    <div class="movie-details">
      <!-- Background image -->
       <!-- Container for content -->
      <div class="container">
        <div class="movie-info">
          <!-- Poster Image -->
          <img src="@/assets/Thumbnail-02-7.jpg" alt="Movie Poster" class="poster">

          <!-- Movie Info -->
          <div class="details">
            <h1>{{ movie.title }}</h1>
            <p class="overview"><strong>Overview:</strong> {{ movie.overview }}</p>
  
            <div class="meta">
              <p><strong>Rating:</strong> ⭐ {{ movie.vote_average }} / 10</p>
              <p><strong>Vote Count:</strong> {{ movie.vote_count }}</p>
              <p><strong>Release Date:</strong> {{ movie.release_date }}</p>
              <p><strong>Runtime:</strong> {{ movie.runtime }} minutes</p>
              <p><strong>Genres:</strong> {{ genres }}</p>
            </div>
  
            <!-- IMDb Link -->
            <a :href="`https://www.imdb.com/title/${movie.imdb_id}`" target="_blank" class="btn-imdb">Watch trailer</a>
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script>
  export default {
    name: "MovieDetails",
    data() {
      return {
        movie: {}
      };
    },
    computed: {
      posterUrl() {
        return `https://image.tmdb.org/t/p/w500/${this.movie.poster_path}`;
      },
      backdropUrl() {
        return `https://image.tmdb.org/t/p/original/${this.movie.backdrop_path}`;
      },
      genres() {
        return this.movie.genres ? this.movie.genres.map(g => g.name).join(', ') : '';
      }
    },
    async mounted() {
      const API_KEY = process.env.VUE_APP_TMDB_API_KEY;
      const movieId = this.$route.params.id;
  
      try {
        const response = await fetch(
          `https://api.themoviedb.org/3/movie/${movieId}?api_key=${API_KEY}&language=en-US`
        );
        this.movie = await response.json();
      } catch (err) {
        console.error("Error fetching movie details:", err);
      }
    }
  };
  </script>
  
  <style scoped>
  .movie-details {
    position: relative;
    min-height: 100vh;
    color: rgb(74, 74, 74);
  }
  
  .backdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    filter: brightness(0.6);
    z-index: -1;
  }
  
  .container {
    padding: 60px 20px;
    max-width: 1200px;
    margin: auto;
  }
  
  .movie-info {
    display: flex;
    gap: 40px;
    align-items: flex-start;
  }
  
  .poster {
  width: 50%;
  max-width: 600px;
  height: auto;
  border-radius: 10px;
  box-shadow: 0 4px 20px rgba(34, 30, 30, 0.3);
}
  
  .details {
    flex: 1;
    min-width: 300px;
  }
  
  .details h1 {
    font-size: 2.5rem;
    margin-bottom: 20px;
  }
  
  .overview {
    font-size: 1.1rem;
    line-height: 1.6;
    margin-bottom: 30px;
    color: #918f8f;
  }
  
  .meta {
    margin-bottom: 20px;
    line-height: 1.8;
  }
  
  .btn-imdb {
    display: inline-block;
    background: #f5c518;
    color: black;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    transition: background 0.3s ease;
  }
  
  .btn-imdb:hover {
    background: #eac312;
  }
  
  /* Responsive Design */
  @media (max-width: 768px) {
    .movie-info {
      flex-direction: column;
      align-items: center;
      text-align: center;
    }
  
    .poster {
      margin-bottom: 40px;
    }
  }
  </style>