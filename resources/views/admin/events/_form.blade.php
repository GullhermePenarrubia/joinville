@php
    $isEdit = isset($event);
@endphp

<div class="form-control">
    <label class="label" for="title"><span class="label-text">Título</span></label>
    <input type="text" id="title" name="title"
           value="{{ old('title', $event->title ?? '') }}"
           class="input input-bordered @error('title') input-error @enderror" required />
    @error('title')
        <label class="label"><span class="label-text-alt text-error">{{ $message }}</span></label>
    @enderror
</div>

<div class="form-control">
    <label class="label" for="description"><span class="label-text">Descrição</span></label>
    <textarea id="description" name="description" rows="4"
              class="textarea textarea-bordered @error('description') textarea-error @enderror" required>{{ old('description', $event->description ?? '') }}</textarea>
    @error('description')
        <label class="label"><span class="label-text-alt text-error">{{ $message }}</span></label>
    @enderror
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="form-control">
        <label class="label" for="date_time"><span class="label-text">Data e Hora</span></label>
        <input type="datetime-local" id="date_time" name="date_time"
               value="{{ old('date_time', isset($event) ? $event->date_time->format('Y-m-d\TH:i') : '') }}"
               class="input input-bordered @error('date_time') input-error @enderror" required />
        @error('date_time')
            <label class="label"><span class="label-text-alt text-error">{{ $message }}</span></label>
        @enderror
    </div>

    <div class="form-control">
        <label class="label" for="location"><span class="label-text">Localização</span></label>
        <input type="text" id="location" name="location"
               value="{{ old('location', $event->location ?? '') }}"
               class="input input-bordered @error('location') input-error @enderror" required />
        @error('location')
            <label class="label"><span class="label-text-alt text-error">{{ $message }}</span></label>
        @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="form-control">
        <label class="label" for="capacity"><span class="label-text">Vagas Disponíveis</span></label>
        <input type="number" id="capacity" name="capacity" min="1"
               value="{{ old('capacity', $event->capacity ?? '') }}"
               class="input input-bordered @error('capacity') input-error @enderror" required />
        @error('capacity')
            <label class="label"><span class="label-text-alt text-error">{{ $message }}</span></label>
        @enderror
    </div>

    <div class="form-control">
        <label class="label" for="category_id"><span class="label-text">Categoria</span></label>
        <select id="category_id" name="category_id"
                class="select select-bordered @error('category_id') select-error @enderror" required>
            <option value="">Selecione...</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $event->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <label class="label"><span class="label-text-alt text-error">{{ $message }}</span></label>
        @enderror
    </div>
</div>

<div class="form-control">
    <label class="label" for="banner">
        <span class="label-text">Banner de Capa {{ $isEdit ? '(opcional na edição)' : '' }}</span>
    </label>
    @if($isEdit && $event->bannerUrl())
        <img src="{{ $event->bannerUrl() }}" alt="Banner atual" class="w-48 h-32 object-cover rounded-lg mb-2" />
    @endif
    <input type="file" id="banner" name="banner" accept="image/*"
           class="file-input file-input-bordered @error('banner') file-input-error @enderror"
           {{ $isEdit ? '' : 'required' }} />
    @error('banner')
        <label class="label"><span class="label-text-alt text-error">{{ $message }}</span></label>
    @enderror
</div>
