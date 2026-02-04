<div class="row border-bottom mb-3">
    <div class="col-sm-12">
        <div class="form-group">
            <label for="achievement" class="required">Achievement</label>
            <textarea name="achievement" id="achievement" class="form-control border-dark" rows="10" {{ $readonly ? 'readonly' : '' }}>
            {{ old('achievement', $data->achievement ?? '') }}
            </textarea>
            @error('achievement')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
    </div>
</div>