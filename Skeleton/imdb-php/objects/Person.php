<?php
class Person implements JsonSerializable
{
    protected $id;
    protected $name;
    protected $DOB;
    protected $deathYear;
    protected $primaryProfession;

    public function __construct($data = [])
    {
    }

public function jsonSerialize()
{
return [
'id' => $this->getId(),
'image_url' => $this->fetchPosterURL(),
'name' => $this->getName(),
'DOB' => $this->getDOB(),
'primaryProfession' => $this->getPrimaryProfession(),
'deathYear' => $this->getDeathYear(),
];
}

function toHtml() // provided function that turns an associative array into html (see genres.php for example)
{
    $imageUrl = $this->fetchPosterURL($this->getId());

    $name = htmlspecialchars($this->name ?? 'No name available');
    $primaryProfession = $this->getPrimaryProfession() ?? 'Unknown';
    $DOB = $this->getDOB() ?? 'Unknown';
    $deathYear = $this->getDeathYear() ?? 'N/A';


return '<div class="card" style="width: 20rem; height: 50rem; margin: 20px auto;">
    <img src="' . htmlspecialchars($imageUrl) . '" alt="' . htmlspecialchars($this->getName()) . ' poster" class="poster-image" style="width:17.5rem; height:20rem; display: block; margin:0 auto;">

    <div class="card-body">
        <h5 class="card-title">' . $name . '</h5>
        <ul class="list-group list-group-flush">
        <li class="list-group-item"><strong>Profession: </strong> ' . $primaryProfession . '</li>
        <li class="list-group-item"><strong>DOB: </strong> ' . $DOB . '</li>
        <li class="list-group-item"><strong>Death year: </strong> ' . $deathYear . '</li>
        </div>
</div>';
}

public function getId()
{
return $this->id;
}



public function getName()
{
return $this->name;
}

public function getPrimaryProfession()
{
return $this->primaryProfession;
}

public function getDOB()
{
return $this->DOB;
}

public function getDeathYear()
{
return $this->deathYear;
}

public function fetchPosterURL($person_id) {
$apiKey = '0e101a44e634fad2018fae6e92df8195';

$tmdbUrl = "https://api.themoviedb.org/3/find/$person_id?api_key=$apiKey&external_source=imdb_id";

$response = file_get_contents($tmdbUrl);
$data = json_decode($response, true);

if (!empty($data['person_results'])) {
    $personData = $data['person_results'][0];
    $imageUrl = !empty($personData['profile_path'])
        ? "https://image.tmdb.org/t/p/w500" . $personData['profile_path']
        : 'images/person_not_found.jpg';
    $name = $personData['name'] ?? 'Unknown';
    return $imageUrl;
} else {
    $imageUrl = 'images/person_not_found.jpg';
    return $imageUrl;
}

}

}
