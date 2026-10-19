@props(['reaction'])

<span role="img" aria-label="{{ ucfirst($reaction) }} reaction" title="{{ ucfirst($reaction) }}" class="inline-flex items-center justify-center text-lg leading-none">
    {{ match ($reaction) {
        'like' => '👍',
        'heart' => '❤️',
        'thanks' => '🙏',
        'laugh' => '😂',
        'wow' => '😮',
        'celebrate' => '🎉',
        'fire' => '🔥',
        'clap' => '👏',
        'sad' => '😢',
        'thinking' => '🤔',
        'love' => '😍',
        'party' => '🥳',
        'handshake' => '🤝',
        'wave' => '👋',
        'raised_hands' => '🙌',
        'ok_hand' => '👌',
        'fingers_crossed' => '🤞',
        'heart_hands' => '🫶',
        default => '✨',
    } }}
</span>
