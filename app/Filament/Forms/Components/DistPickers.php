<?php

namespace App\Filament\Forms\Components;

use Closure;
use Filament\Forms\Components\Field;

class DistPickers extends Field
{
    protected string $view = 'filament.forms.components.dist-pickers';

    protected array $regionFields = ['province', 'city', 'district'];

    protected ?string $detailField = null;

    protected array $coordinateFields = ['longitude', 'latitude'];

    protected int $mapHeight = 300;

    protected bool | Closure $isRequired = false;

    protected function setUp(): void
    {
        parent::setUp();

        $this->addValidationRule();
    }

    public function required(bool | Closure $condition = true): static
    {
        $this->isRequired = $condition;
        
        // 添加自定义验证规则
        
        
        return $this;
    }

    protected function addValidationRule(): void
    {
        $this->rules([
            fn (): Closure => function (string $attribute, $value, Closure $fail) {
                // 检查是否需要验证
                $isRequired = $this->isRequired instanceof Closure 
                    ? ($this->isRequired)() 
                    : (bool) $this->isRequired;
                
                if (!$isRequired) {
                    return;
                }
                
                // 获取表单数据，优先从表单状态获取，否则从请求数据获取
                $formData = [];
                try {
                    $form = $this->getForm();
                    $formData = $form?->getState() ?? [];
                } catch (\Exception $e) {
                    // 如果无法获取表单状态，尝试从请求数据获取
                }
                
                // 如果表单数据为空，尝试从请求数据获取
                if (empty($formData)) {
                    $formData = request()->all();
                }
                
                // 检查所有必需的字段（5项：省份、城市、区县、经度、纬度）
                $regionFields = $this->getRegionFields();
                $coordinateFields = $this->getCoordinateFields();
                
                $missing = [];
                
                // 检查省市区字段
                foreach ($regionFields as $field) {
                    $fieldValue = $formData[$field] ?? '';
                    // 检查是否为空（排除字符串 '0'，因为 '0' 可能是有效值）
                    if (empty($fieldValue) && $fieldValue !== '0') {
                        $missing[] = $field;
                    }
                }
                
                // 检查经纬度字段
                foreach ($coordinateFields as $field) {
                    $fieldValue = $formData[$field] ?? '';
                    // 检查是否为空（排除字符串 '0'，因为 '0' 可能是有效值）
                    if (empty($fieldValue) && $fieldValue !== '0') {
                        $missing[] = $field;
                    }
                }
                
                // 如果有缺失的字段，显示错误
                if (!empty($missing)) {
                    $fieldLabels = [
                        'province' => '省份',
                        'city' => '城市',
                        'district' => '区县',
                        'longitude' => '经度',
                        'latitude' => '纬度',
                    ];
                    
                    $missingLabels = array_map(fn($field) => $fieldLabels[$field] ?? $field, $missing);
                    $fail('地区选择不能为空，请填写：' . implode('、', $missingLabels));
                }
            }
        ]);
    }

    public static function distpickers(array $regionFields, string $label = ''): static
    {
        $component = static::make('distpickers');
        $component->label($label);
        $component->region($regionFields);

        // This field does not map to a single state value
        $component->dehydrated(false);

        return $component;
    }

    public function region(array $regionFields): static
    {
        $this->regionFields = array_values($regionFields);

        return $this;
    }

    public function detail(string $detailField): static
    {
        $this->detailField = $detailField;

        return $this;
    }

    public function coordinate(array $coordinateFields): static
    {
        $this->coordinateFields = array_values($coordinateFields);

        return $this;
    }

    public function height(int $height): static
    {
        $this->mapHeight = max(200, $height);

        return $this;
    }

    public function getRegionFields(): array
    {
        return $this->regionFields;
    }

    public function getDetailField(): ?string
    {
        return $this->detailField;
    }

    public function getCoordinateFields(): array
    {
        return $this->coordinateFields;
    }

    public function getMapHeight(): int
    {
        return $this->mapHeight;
    }

    public function getCityJsonPath(): string
    {
        return resource_path('json/cityData.json');
    }
}


