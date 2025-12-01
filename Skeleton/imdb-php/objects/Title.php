<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link href="https://fonts.googleapis.com/css2?family=Sigmar+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="title.css">

</head>
<body>
<?php
class Title implements JsonSerializable
{
    protected $id;
    protected $image_url;
    protected $title_type;
    protected $primary_title;
    protected $original_title;
    protected $is_adult;
    protected $start_year;
    protected $end_year;
    protected $runtime_minutes;
    protected $rating;
    protected $votes;
    protected $genres;
    protected $directors_count;
    protected $principals_count;
    protected $writers_count;

    public function __construct()
    {
    }

    public function jsonSerialize()
    {
        return [
            'id' => $this->getId(),
            'image_url' => $this->fetchPosterUrl(),
            'title_type' => $this->getTitleType(),
            'primary_title' => $this->getPrimaryTitle(),
            'original_title' => $this->getOriginalTitle(),
            'is_adult' => $this->getIsAdult(),
            'start_year' => $this->getStartYear(),
            'end_year' => $this->getEndYear(),
            'runtime_minutes' => $this->getRuntimeMinutes(),
            'rating' => $this->getRating(),
            'votes' => $this->getVotes(),
            'genres' => $this->getGenres(),
            'directors_count' => $this->getDirectorsCount(),
            'principals_count' => $this->getPrincipalsCount(),
            'writers_count' => $this->getWritersCount(),

        ];
    }

    function toHtml() // provided function that turns an associative array into html (see genres.php for example)
    {
        $imageUrl = $this->fetchPosterUrl($this->getId());
        $originalTitle = htmlspecialchars($this->original_title ?? 'No title available');
        $rating = $this->getRating() ?? 'N/A';
        $runtime = $this->getRuntimeMinutes() ?? 'Unknown';
        $startYear = $this->getStartYear() ?? 'Unknown';
        $principalsCount = $this->getPrincipalsCount() ?? 'N/A';
        $directorsCount = $this->getDirectorsCount() ?? 'N/A';
        $writersCount = $this->getWritersCount() ?? 'N/A';


        return '
<div class="card" style="width: 20rem; height: 50rem; margin: 20px auto;">
    <img src="' . htmlspecialchars($imageUrl) . '" alt="' . htmlspecialchars($this->original_title) . ' poster" class="poster-image" style="width:17.5rem; height:20rem; display: block; margin:0 auto;">

    <div class="card-body">
        <h5 class="card-title">' . $originalTitle . '</h5>
        <ul class="list-group list-group-flush">
            <li class="list-group-item"><strong>Rating:</strong> ' . $rating . '</li>
            <li class="list-group-item"><strong>Runtime:</strong> ' . $runtime . ' min</li>
            <li class="list-group-item"><strong>Year:</strong> ' . $startYear . '</li>
            <li class="list-group-item"><strong>Principals:</strong> ' . $principalsCount . '</li>
            <li class="list-group-item"><strong>Directors:</strong> ' . $directorsCount . '</li>
            <li class="list-group-item"><strong>Writers:</strong> ' . $writersCount . '</li>
            
        </ul>
    </div>
</div>';
    }



    public function getId()
    {
        return $this->id;
    }

    public function getImageUrl()
    {
        return $this->image_url ?? "./images/movie_not_found.jpg";
    }

    public function getTitleType()
    {
        return $this->title_type;
    }

    public function getPrimaryTitle()
    {
        return $this->primary_title;
    }

    public function getOriginalTitle()
    {
        return $this->original_title;
    }

    public function getIsAdult()
    {
        return $this->is_adult;
    }

    public function getStartYear()
    {
        return $this->start_year;
    }

    public function getEndYear()
    {
        return $this->end_year;
    }

    public function getRuntimeMinutes()
    {
        return $this->runtime_minutes;
    }

    public function getRating()
    {
        return $this->rating;
    }

    public function getVotes()
    {
        return $this->votes;
    }

    public function getGenres()
    {
        return $this->genres;
    }

    public function getDirectorsCount()
    {
        return $this->directors_count;
    }

    public function getPrincipalsCount()
    {
        return $this->principals_count;
    }

    public function getWritersCount()
    {
        return $this->writers_count;
    }



    function fetchPosterUrl($imdbId) {
        $apiKey = '552281bb';
        $omdbUrl = "http://www.omdbapi.com/?i=$imdbId&apikey=$apiKey";

        $response = @file_get_contents($omdbUrl);
        if ($response === false) return 'images/movie_not_found.jpg';

        $data = json_decode($response, true);
        if (isset($data['Response']) && $data['Response'] === 'True' && !empty($data['Poster']) && $data['Poster'] !== 'N/A') {
            return $data['Poster'];
        }
        return 'images/movie_not_found.jpg';
    }

}

