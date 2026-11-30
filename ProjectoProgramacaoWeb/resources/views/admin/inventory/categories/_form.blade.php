<div class="space-y-5">
    <div>
        <x-label for="cat-name" :required="true">Nome</x-label>
        <x-input id="cat-name" name="name" type="text" value="{{ old('name', $category->name ?? '') }}" :has-error="$errors->has('name')" required class="mt-1.5" />
        <x-field-error name="name" />
    </div>
    <div>
        <x-label for="cat-desc">Descrição</x-label>
        <x-textarea id="cat-desc" name="description" rows="3" :has-error="$errors->has('description')" class="mt-1.5">{{ old('description', $category->description ?? '') }}</x-textarea>
        <x-field-error name="description" />
    </div>
</div>
