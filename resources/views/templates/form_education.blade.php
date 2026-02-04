<div class="row border-bottom mb-3">
    <div class="col-sm-12">
        <div class="form-group">
            <label for="education" class="required">Education</label>
            <textarea name="education" id="education" class="form-control border-dark" rows="10" {{ $readonly ? 'readonly' : '' }}>
            {{ old('education', $data->education ?? '') }}
            </textarea>
            @error('education')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
    </div>
</div>