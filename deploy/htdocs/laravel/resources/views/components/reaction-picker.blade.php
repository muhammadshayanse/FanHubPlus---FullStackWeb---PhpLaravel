@props(['name' => 'admin_reaction', 'value' => null, 'idPrefix' => null])

@php($idPrefix = $idPrefix ?? $name)

@php($reactions = [
    'like' => '👍', 'heart' => '❤️', 'thanks' => '🙏', 'laugh' => '😂', 'wow' => '😮', 'celebrate' => '🎉',
    'handshake' => '🤝', 'wave' => '👋', 'raised_hands' => '🙌', 'ok_hand' => '👌', 'fingers_crossed' => '🤞', 'heart_hands' => '🫶',
])

<div class="fh-reaction-picker" x-data="{ selected: @js($value) }">
    <input type="hidden" name="{{ $name }}" :value="selected || ''">
    <div class="fh-reaction-picker__grid" role="radiogroup" aria-label="Choose a reaction">
        @foreach ($reactions as $reaction => $emoji)
            @php($id = str_replace(['[', ']', ' '], '-', $idPrefix).'-'.$reaction)
            <label class="fh-reaction-picker__option" for="{{ $id }}" title="{{ ucfirst($reaction) }}" aria-label="{{ ucfirst($reaction) }}">
                <input id="{{ $id }}" class="fh-reaction-picker__input" type="radio" name="{{ $name }}" value="{{ $reaction }}" x-model="selected" @checked($value === $reaction) aria-label="{{ ucfirst($reaction) }}">
                <span aria-hidden="true">{{ $emoji }}</span>
            </label>
        @endforeach
    </div>
    <button type="button" class="fh-reaction-picker__clear" @click="selected = null" aria-label="Clear reaction" title="Clear reaction">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
    </button>
</div>
