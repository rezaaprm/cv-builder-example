<div class="row border-bottom mb-3">
    <div class="col-sm-12">
        <div class="form-group">
            <label for="about" class="required">About</label>
            <textarea name="about_me" id="about_me" class="form-control border-dark" rows="10" {{ $readonly ? 'readonly' : '' }}>
            {{ old('about_me', $data->about_me ?? '') }}
            </textarea>
            @error('about_me')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
    </div>
</div>