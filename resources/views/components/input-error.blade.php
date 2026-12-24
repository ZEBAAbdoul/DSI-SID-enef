{{-- Deux usages : :field="'name'" (sac d'erreurs par défaut) ou :messages="$errors->get('name')" --}}
@props(['field' => null, 'messages' => null])

@php($messages = $field !== null ? $errors->get($field) : $messages)

@foreach ((array) $messages as $message)
    <span {{ $attributes->merge(['class' => 'd-block text-danger']) }}>{{ $message }}</span>
@endforeach
