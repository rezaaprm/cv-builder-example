<div class="row border-bottom mb-3">
    <div class="col-sm-12">
        <div class="form-group">
            <label for="practical" class="required">Practical</label>
            <textarea name="practical" id="practical" class="form-control border-dark" rows="10" {{ $readonly ? 'readonly' : '' }}>
            {{ old('practical', $data->practical ?? '') }}
            </textarea>
            @error('practical')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
    </div>
</div>