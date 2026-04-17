# TMDB Integration Setup

## Getting a TMDB API Key

1. Go to [TMDB Website](https://www.themoviedb.org/)
2. Create an account or sign in
3. Go to your account settings
4. Click on "API" in the left sidebar
5. Request an API key (it's free for personal use)
6. Copy your API key

## Setting up the API Key

1. Open the `.env` file in your Laravel project
2. Find the line: `TMDB_API_KEY=your_tmdb_api_key_here`
3. Replace `your_tmdb_api_key_here` with your actual TMDB API key
4. Save the file

## Features Added

- **Search TMDB Movies**: Search for movies by title or browse popular movies
- **View Movie Details**: See full movie information from TMDB
- **Import to Library**: Add movies from TMDB to your personal library
- **Duplicate Prevention**: Won't add the same movie twice to your library

## Usage

1. Go to your movies page
2. Click "Search TMDB Movies"
3. Search for movies or browse popular ones
4. Click "View Details" to see more information
5. Click "Add to My Library" to import the movie

The imported movie will include:
- Title
- Description (overview)
- Genres
- Release year
- TMDB rating (for reference)

You can still edit these details and add your own personal rating after importing.