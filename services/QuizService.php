<?php

class QuizService {

    public static function fetchQuestions() {
        $json = file_get_contents("https://opentdb.com/api.php?amount=15");
        $data = json_decode($json, true);
        return $data['results'];
    }

    public static function prepareOptions($q) {
        $options = $q['incorrect_answers'];
        $options[] = $q['correct_answer'];
        shuffle($options);
        return $options;
    }
}
