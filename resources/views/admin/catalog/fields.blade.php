@foreach($config['fields'] as $field)
  @php($value = old($field['key'], $formData ? data_get($formData, $field['key']) : null))
  @if($field['type'] === 'checkbox')
    <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="{{ $field['key'] }}" value="1" id="{{ $formId }}-{{ $field['key'] }}" @checked(old($field['key'], $formData ? data_get($formData, $field['key']) : true))><label class="form-check-label" for="{{ $formId }}-{{ $field['key'] }}">{{ $field['label'] }}</label></div>
  @else
    <div class="mb-3">
      <label class="form-label" for="{{ $formId }}-{{ $field['key'] }}">{{ $field['label'] }}</label>
      @if($field['type'] === 'textarea')
        <textarea class="form-control" rows="2" id="{{ $formId }}-{{ $field['key'] }}" name="{{ $field['key'] }}" placeholder="{{ $field['label'] }}">{{ $value }}</textarea>
      @elseif($field['type'] === 'select')
        <select class="form-select" id="{{ $formId }}-{{ $field['key'] }}" name="{{ $field['key'] }}" required><option value="">Pilih...</option>@foreach($field['options'] as $optionValue => $optionLabel)<option value="{{ $optionValue }}" @selected((string)$value === (string)$optionValue)>{{ $optionLabel }}</option>@endforeach</select>
      @else
        <input class="form-control" type="{{ $field['type'] }}" id="{{ $formId }}-{{ $field['key'] }}" name="{{ $field['key'] }}" value="{{ $field['type'] === 'password' ? '' : $value }}" placeholder="{{ $field['type'] === 'password' && $formData ? 'Kosongkan untuk tetap memakai kata sandi lama' : $field['label'] }}" @if($field['type'] === 'number') min="0" step="{{ $field['step'] ?? '1' }}" @endif @if($field['type'] === 'password') minlength="8" @endif>
      @endif
    </div>
  @endif
@endforeach
