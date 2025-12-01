<?php

require_once 'connection.php';
require_once './objects/ArrayValue.php';
require_once './objects/Title.php';
require_once './objects/Person.php';

/**
 * Create connection to the database
 *
 * @return PDO (PHP Data Objects) provides access to the database
 */
function openConnection(): PDO
{
    try {
        $pdo = new PDO(
            CONNECTION_STRING,
            CONNECTION_USER,
            CONNECTION_PASSWORD,
            CONNECTION_OPTIONS
        );
    } catch (PDOException $e) {
        throw new PDOException($e->getMessage(), (int)$e->getCode());
    }

    return $pdo;
}

function getTitles($offset, $limit, $title)
{
    $query = "SELECT t.tconst as id, titleType as title_type, primaryTitle as primary_title, 
                     originalTitle as original_title, isAdult as is_adult, startYear as start_year, 
                     endYear as end_year, runtimeMinutes as runtime_minutes, t.genres, 
                     r.averageRating as rating, r.numVotes as votes,
                     (
                         SELECT count(*)
                         FROM title_director_trim d
                         WHERE d.tconst = t.tconst
                     ) as directors_count,
                     (
                         SELECT count(*)
                         FROM title_principals_trim p
                         WHERE p.tconst = t.tconst
                     ) as principals_count,
                     (
                         SELECT count(*)
                         FROM title_writer_trim w
                         WHERE w.tconst = t.tconst
                     ) as writers_count
              FROM title_basics_trim t
              JOIN title_ratings_trim r on r.tconst = t.tconst
              WHERE 1 = 1 ";

    if (!empty($title)) {
        $query .= "AND (primaryTitle LIKE :title or originalTitle LIKE :title) ";
    }

    $query .= "LIMIT :limit OFFSET :offset";

    try {
        $imdb = openConnection();
        $stmt = $imdb->prepare($query);

        if (!empty($title)) {
            $title = "%" . $title . "%";
            $stmt->bindParam(':title', $title, PDO::PARAM_STR);
        }

        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $objects = $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Title::class);
    } catch (PDOException $e) {
        die($e->getMessage());
    }
    return $objects;
}

function getTitleCount($title)
{
    $query = "SELECT count(*) AS title_count
              FROM title_basics_trim AS t
              JOIN title_ratings_trim r on r.tconst = t.tconst
              WHERE 1 = 1 ";

    if (!empty($title)) {
        $query = $query . "AND (primaryTitle LIKE :title or originalTitle LIKE :title) ";
    }

    try {
        $db = openConnection();
        $stmt = $db->prepare($query);

        if (!empty($title)) {
            $title = "%" . $title . "%";
            $stmt->bindParam(':title', $title, PDO::PARAM_STR);
        }

        $stmt->execute();
        $row = $stmt->fetch();

    } catch (PDOException $e) {
        die($e->getMessage());
    }

    return $row["title_count"];
}

function getTitle($id) {
    $query = "SELECT t.tconst as id, titleType as title_type, primaryTitle as primary_title,
                     originalTitle as original_title, isAdult as is_adult, startYear as start_year,
                     endYear as end_year, runtimeMinutes as runtime_minutes, r.averageRating as rating,
                     numVotes as votes,
                     (
                         SELECT count(*)
                         FROM title_director_trim d
                         WHERE d.tconst = t.tconst
                     ) as directors_count,
                     (
                         SELECT count(*)
                         FROM title_principals_trim p
                         WHERE p.tconst = t.tconst
                     ) as principals_count,
                     (
                         SELECT count(*)
                         FROM title_writer_trim w
                         WHERE w.tconst = t.tconst
                     ) as writers_count
              FROM title_basics_trim t
              JOIN title_ratings_trim r on r.tconst = t.tconst
              WHERE t.tconst = :id";

    try {
        $imdb = openConnection();
        $stmt = $imdb->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);

        $stmt->execute();
        $object = $stmt->fetchObject(Title::class);
    } catch (PDOException $e) {
        die($e->getMessage());
    }
    return $object;
}



function search($searchTerm, $limit, $offset) {
    $titles = getTitles($offset, $limit, $searchTerm);
    $count = getTitleCount($searchTerm);
    return [
        "movies" => $titles,
        "movies_count" => $count
    ];
}

function searchPeople($searchTerm, $limit, $offset) {
    $titles = getPeople($offset, $limit, $searchTerm);
    $count = getPeopleCount($searchTerm);
    return [
        "movies" => $titles,
        "movies_count" => $count
    ];
}

function big_search($searchTerm) {
    $titles = getTitles(0, PHP_INT_MAX, $searchTerm);
    $title_count = getTitleCount($searchTerm);

    $people = getPeople(0, PHP_INT_MAX, $searchTerm);
    $people_count = getPeopleCount($searchTerm);

    return [
        "titles" => $titles,
        "title_count" => $title_count,
        "people" => $people,
        "people_count" => $people_count
    ];
}

function getPeople($offset, $limit, $title)  {
        $query = "SELECT t.nconst as id, primaryName as name, birthYear as DOB, 
                  deathYear as deathYear, primaryProfession as primaryProfession
                     
              FROM name_basics_trim t
              
              WHERE 1 = 1 ";

        if (!empty($title)) {
            $query .= " AND (primaryName LIKE :title) ";
        }

        $query .= "LIMIT :limit OFFSET :offset";

        try {
            $imdb = openConnection();
            $stmt = $imdb->prepare($query);

            if (!empty($title)) {
                $title = "%" . $title . "%";
                $stmt->bindParam(':title', $title, PDO::PARAM_STR);
            }

            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            $objects = $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Person::class);
        } catch (PDOException $e) {
            die($e->getMessage());
        }
        return $objects;

}
//JOIN people_ratings_trim r on r.tconst = t.tconst
//WHERE 1 = 1
function getPeopleCount($title)
{
    $query = "SELECT count(*) AS people_count
              FROM name_basics_trim AS t
              WHERE 1 =1";

    if (!empty($title)) {
        $query = $query . " AND (primaryName LIKE :title) ";
    }

    try {
        $db = openConnection();
        $stmt = $db->prepare($query);

        if (!empty($title)) {
            $title = "%" . $title . "%";
            $stmt->bindParam(':title', $title, PDO::PARAM_STR);
        }

        $stmt->execute();
        $row = $stmt->fetch();

    } catch (PDOException $e) {
        die($e->getMessage());
    }

    return $row["people_count"];
}



function getPerson($id) {
    $query = "SELECT
    nconst AS id,
    primaryName AS name,
    birthYear AS DOB,
    deathYear AS deathYear,
    primaryProfession AS primaryProfession
FROM name_basics_trim
WHERE nconst = :id";


    try {
        $imdb = openConnection();
        $stmt = $imdb->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();

        $person = $stmt->fetchObject(Person::class);
    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
    return $person;
}


function getKnownForTitles($nconst) {
    $query = "
        SELECT t.tconst, t.primaryTitle
        FROM known_for_titles_trim k
        JOIN title_basics_trim t ON k.tconst = t.tconst
        WHERE k.nconst = :nconst
        LIMIT 5
    ";

    try {
        $imdb = openConnection();
        $stmt = $imdb->prepare($query);
        $stmt->bindParam(':nconst', $nconst, PDO::PARAM_STR);
        $stmt->execute();

        $titles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }

    return $titles;
}


?>