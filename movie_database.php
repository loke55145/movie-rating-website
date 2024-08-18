<?php
include 'database.php';

ini_set('max_execution_time', 300);

// Check if connection was established successfully
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

function log_message($message) {
    $log_file = 'log.txt';
    file_put_contents($log_file, date('Y-m-d H:i:s') . " - " . $message . "\n", FILE_APPEND);
}

$api_key = '706cf8ca5fcd6f678277a325ea8b2a9d';

$languageMap = array(
    'en' => 'English',
    'es' => 'Spanish',
    'fr' => 'French',
    'de' => 'German',
    'it' => 'Italian',
    'ja' => 'Japanese',
    'zh' => 'Chinese',
    'hi' => 'Hindi',
    'ko' => 'Korea'
    // Add more language codes and names as needed
);


for ($page = 1; $page <= 4; $page++) {
    $movie_api_url = 'https://api.themoviedb.org/3/movie/popular?api_key=' . $api_key . '&language=en-US&page=' . $page;
    $latest_movie_response = @file_get_contents($movie_api_url);
    
    if ($latest_movie_response === FALSE) {
        log_message("Failed to fetch data from API on page " . $page);
        continue; // Skip to the next iteration if the API call fails
    }

    $latest_movies = json_decode($latest_movie_response, true);

    if ($latest_movies && isset($latest_movies['results'])) {
        foreach ($latest_movies['results'] as $latest_movie) {
            $movie_id = $latest_movie['id'];
            $title = mysqli_real_escape_string($con, $latest_movie['title']);
            $synopsis = mysqli_real_escape_string($con, $latest_movie['overview']);
            $release_date = mysqli_real_escape_string($con, $latest_movie['release_date']);
            $poster_img = mysqli_real_escape_string($con, $latest_movie['poster_path']);
            $rating = mysqli_real_escape_string($con, $latest_movie['vote_average']);
            $new_rating = $rating / 2;

            // Fetch movie credits
            $credits_api_url = 'https://api.themoviedb.org/3/movie/' . $movie_id . '/credits?api_key=' . $api_key;
            $credits_response = @file_get_contents($credits_api_url);
            $credits = json_decode($credits_response, true);

            $director = '';
            $cast_names = [];
            if (isset($credits['crew'])) {
                foreach ($credits['crew'] as $crew_member) {
                    if ($crew_member['job'] == 'Director') {
                        $director = mysqli_real_escape_string($con, $crew_member['name']);
                        break;
                    }
                }
            }

            if (isset($credits['cast'])) {
                foreach ($credits['cast'] as $cast_member) {
                    $cast_names[] = mysqli_real_escape_string($con, $cast_member['name']);
                }
            }
            $cast = implode(', ', $cast_names);

            // Fetch detailed movie data
            $details_api_url = 'https://api.themoviedb.org/3/movie/' . $movie_id . '?api_key=' . $api_key . '&language=en-US';
            $details_response = @file_get_contents($details_api_url);
            $details = json_decode($details_response, true);

            $genre_ids = $details['genres'];
            $genre_names = array_map(function($genre) {
                return $genre['name'];
            }, $genre_ids);
            $genre = implode(', ', $genre_names);

            // Extract additional information
            $runtime = isset($details['runtime']) ? intval($details['runtime']) : 0;
            $language_code = isset($details['original_language']) ? $details['original_language'] : '';
            $language = isset($languageMap[$language_code]) ? $languageMap[$language_code] : $details['original_language'];  
            $countries = isset($details['production_countries']) ? array_map(function($country) {
                return $country['name'];
            }, $details['production_countries']) : [];
            $country = implode(', ', $countries);

            // Insert into database
            $sql = "INSERT INTO movies (tmdb_id, title, synopsis, release_date, genre, director, cast, poster_img, rating, runtime, language, country) 
                    VALUES ('$movie_id', '$title', '$synopsis', '$release_date', '$genre', '$director', '$cast', '$poster_img', '$new_rating', '$runtime', '$language', '$country')";
            $result = mysqli_query($con, $sql);

            if (!$result) {
                log_message("Error inserting movie: " . mysqli_error($con) . " for movie: " . $title);
            } else {
                log_message("Latest movie inserted: $title");
            }
        }
    } else {
        log_message("No movies found on page " . $page);
    }
}

//header('Location: movie_main.php');
exit;
?>
