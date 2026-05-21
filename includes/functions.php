<?php
/**
 * Fonctions utilitaires pour l'application Examlap
 */

/**
 * Génère des questions à partir d'un contenu pédagogique
 * 
 * @param string $content Le contenu pédagogique
 * @param int $num_questions Le nombre de questions à générer
 * @return array Les questions générées
 */
function generateQuestionsFromContent($content, $num_questions) {
    // Cette fonction simule la génération de questions
    // Dans une application réelle, vous pourriez utiliser une API d'IA comme OpenAI
    
    $questions = [];
    $paragraphs = explode("\n\n", $content);
    $paragraphs = array_filter($paragraphs, function($p) {
        return strlen(trim($p)) > 50; // Filtrer les paragraphes trop courts
    });
    
    // S'assurer qu'on a assez de paragraphes
    if (count($paragraphs) < $num_questions) {
        $paragraphs = array_merge($paragraphs, $paragraphs); // Dupliquer si nécessaire
    }
    
    // Sélectionner des paragraphes aléatoires
    $selected_paragraphs = array_rand(array_flip($paragraphs), min($num_questions, count($paragraphs)));
    if (!is_array($selected_paragraphs)) {
        $selected_paragraphs = [$selected_paragraphs];
    }
    
    // Types de questions possibles
    $question_types = ['qcm', 'true_false', 'essay'];
    
    foreach ($selected_paragraphs as $index => $paragraph) {
        if (count($questions) >= $num_questions) break;
        
        // Choisir un type de question aléatoire
        $type = $question_types[array_rand($question_types)];
        
        // Extraire des mots clés du paragraphe
        $words = str_word_count($paragraph, 1);
        $keywords = array_filter($words, function($word) {
            return strlen($word) > 4; // Mots de plus de 4 lettres
        });
        
        if (empty($keywords)) continue;
        
        $keyword = $keywords[array_rand($keywords)];
        $points = rand(1, 5); // Points aléatoires entre 1 et 5
        
        switch ($type) {
            case 'qcm':
                // Générer une question QCM
                $question = "Quelle est la signification de \"$keyword\" dans le contexte suivant : \"" . substr($paragraph, 0, 100) . "...\" ?";
                
                // Générer des options
                $options = [];
                $correct_index = rand(0, 3);
                
                for ($i = 0; $i < 4; $i++) {
                    if ($i === $correct_index) {
                        // Option correcte basée sur le contexte
                        $options[] = [
                            'text' => "C'est " . substr($paragraph, strpos($paragraph, $keyword) - 20, 40),
                            'is_correct' => true
                        ];
                    } else {
                        // Options incorrectes
                        $random_keyword = $keywords[array_rand($keywords)];
                        $options[] = [
                            'text' => "C'est lié à $random_keyword",
                            'is_correct' => false
                        ];
                    }
                }
                
                $questions[] = [
                    'question' => $question,
                    'type' => $type,
                    'points' => $points,
                    'options' => $options
                ];
                break;
                
            case 'true_false':
                // Générer une question Vrai/Faux
                $is_true = (bool)rand(0, 1);
                
                if ($is_true) {
                    $question = "Vrai ou Faux : " . substr($paragraph, 0, 100) . "...";
                } else {
                    // Inverser le sens pour créer une affirmation fausse
                    $question = "Vrai ou Faux : " . str_replace(
                        ['est', 'sont', 'a', 'ont', 'peut', 'peuvent'],
                        ['n\'est pas', 'ne sont pas', 'n\'a pas', 'n\'ont pas', 'ne peut pas', 'ne peuvent pas'],
                        substr($paragraph, 0, 100)
                    ) . "...";
                }
                
                $options = [
                    ['text' => 'Vrai', 'is_correct' => $is_true],
                    ['text' => 'Faux', 'is_correct' => !$is_true]
                ];
                
                $questions[] = [
                    'question' => $question,
                    'type' => $type,
                    'points' => $points,
                    'options' => $options
                ];
                break;
                
            case 'essay':
                // Générer une question de rédaction
                $question = "Expliquez en détail le concept de \"$keyword\" mentionné dans le texte et développez ses implications.";
                
                $questions[] = [
                    'question' => $question,
                    'type' => $type,
                    'points' => $points,
                    'answer' => "L'explication devrait inclure les éléments suivants du texte : " . $paragraph
                ];
                break;
        }
    }
    
    // Si on n'a pas assez de questions, compléter avec des questions génériques
    while (count($questions) < $num_questions) {
        $type = $question_types[array_rand($question_types)];
        $points = rand(1, 5);
        
        switch ($type) {
            case 'qcm':
                $question = "Quelle est l'idée principale du texte ?";
                $options = [
                    ['text' => 'Option A', 'is_correct' => true],
                    ['text' => 'Option B', 'is_correct' => false],
                    ['text' => 'Option C', 'is_correct' => false],
                    ['text' => 'Option D', 'is_correct' => false]
                ];
                
                $questions[] = [
                    'question' => $question,
                    'type' => $type,
                    'points' => $points,
                    'options' => $options
                ];
                break;
                
            case 'true_false':
                $question = "Le texte présente des arguments contradictoires.";
                $options = [
                    ['text' => 'Vrai', 'is_correct' => false],
                    ['text' => 'Faux', 'is_correct' => true]
                ];
                
                $questions[] = [
                    'question' => $question,
                    'type' => $type,
                    'points' => $points,
                    'options' => $options
                ];
                break;
                
            case 'essay':
                $question = "Analysez les principaux arguments présentés dans le texte et donnez votre opinion.";
                
                $questions[] = [
                    'question' => $question,
                    'type' => $type,
                    'points' => $points,
                    'answer' => "L'analyse devrait inclure une discussion des arguments principaux et une opinion personnelle bien argumentée."
                ];
                break;
        }
    }
    
    return $questions;
}

/**
 * Nettoie une chaîne de caractères pour éviter les injections XSS
 * 
 * @param string $data La chaîne à nettoyer
 * @return string La chaîne nettoyée
 */
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>
