<?php
require_once __DIR__ . '/../init.php';

class TopicController {
    
    public static function getTopicsBySubject($subject_id) {
        $topic = new Topic();
        return $topic->getBySubject($subject_id);
    }

    public static function getTopicById($id) {
        $topic = new Topic();
        return $topic->getById($id);
    }

    public static function createTopic($data, $subject_id) {
        if (empty($data['title'])) {
            return ['success' => false, 'message' => 'Title is required.'];
        }
        $topic = new Topic();
        $topic->subject_id = $subject_id;
        $topic->title = htmlspecialchars(trim($data['title']));
        $topic->description = htmlspecialchars(trim($data['description'] ?? ''));
        $topic->content = $data['content'] ?? '';
        $topic->order_num = $topic->getNextOrderNum($subject_id);

        if ($topic->create()) {
            return ['success' => true, 'message' => 'Topic created successfully!'];
        }

        return ['success' => false, 'message' => 'Failed to create topic.'];
    }

    public static function updateTopic($data, $topic_id) {
        
        if (empty($data['title'])) {
            return ['success' => false, 'message' => 'Title is required.'];
        }

        $topic = new Topic();
        $topic->id = $topic_id;
        $topic->title = htmlspecialchars(trim($data['title']));
        $topic->description = htmlspecialchars(trim($data['description'] ?? ''));
        $topic->content = $data['content'] ?? '';
        $topic->order_num = intval($data['order_num'] ?? 0);

        if ($topic->update()) {
            return ['success' => true, 'message' => 'Topic updated successfully!'];
        }

        return ['success' => false, 'message' => 'Failed to update topic.'];
    }

    public static function deleteTopic($topic_id) {
        $topic = new Topic();
        if ($topic->delete($topic_id)) {
            return ['success' => true, 'message' => 'Topic deleted successfully!'];
        }
        return ['success' => false, 'message' => 'Failed to delete topic.'];
    }
}
?>