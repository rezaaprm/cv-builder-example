<div class="row border-bottom mb-3">
    <div class="col-sm-12">
        <div class="form-group">
            <label for="organisational" class="required">Organisational</label>
            <textarea name="organisational" id="organisational" class="form-control border-dark" rows="10" {{ $readonly ? 'readonly' : '' }}>
            {{ old('organisational', $data->organisational ?? '') }}
            </textarea>
            @error('organisational')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
    </div>
</div>