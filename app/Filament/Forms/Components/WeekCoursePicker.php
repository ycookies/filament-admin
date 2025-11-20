<?php

namespace App\Filament\Forms\Components;

use Closure;
use Filament\Forms\Components\Field;
use App\Models\Subject;

class WeekCoursePicker extends Field
{
    protected string $view = 'filament.forms.components.week-course-picker';

    /**
     * List of supported locales
     */
    protected $supportedLocales = [
        'en',
        'zh_CN',
        'zh_TW'
    ];

    /**
     * Week days mapping
     */
    protected array $weekDays = [
        1 => '周一',
        2 => '周二',
        3 => '周三',
        4 => '周四',
        5 => '周五',
        6 => '周六',
        7 => '周日',
    ];

    /**
     * Subjects options (id => name)
     */
    protected array $subjects = [];

    /**
     * Course time config
     */
    protected array $courseTimeConfig = [];

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->default('{}');
        
        // Set default locale
        $this->setLocale();
        
        // Load default subjects if not set
        // if (empty($this->subjects)) {
        //     $this->subjects = Subject::where('level', 4)->pluck('name', 'id')->toArray();
        // }
        
        // Load default course time config if not set
        // if (empty($this->courseTimeConfig)) {
        //     $this->courseTimeConfig = self::getDefaultCourseTimeConfig();
        // }

        
        
        // Add validation rule in setUp to ensure it's always present
        $this->addValidationRule();
    }
    
    /**
     * Add validation rule
     */
    protected function addValidationRule(): void
    {
        $this->rules([
            fn (): Closure => function (string $attribute, $value, Closure $fail) {
                info('week_course_picker:'.$value);
                if (empty($value) || $value === '{}' || $value === null) {
                    $fail('请填写完整');
                    return;
                }
                $schedule = json_decode($value, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    $fail('数据格式错误');
                    return;
                }
                if (!is_array($schedule)) {
                    $fail('未收到数据');
                    return;
                }

                // Check all cells using courseTimeConfig
                $missing = [];
                $courseTimeConfig = $this->getCourseTimeConfig();
                foreach ($courseTimeConfig as $period => $timeInfo) {
                    foreach ($this->weekDays as $weekDay => $weekDayName) {
                        $key = "{$period}-{$weekDay}";
                        $subjectId = $schedule[$key] ?? null;
                        
                        // Check if subject is selected (must be non-empty string or non-zero integer)
                        if (empty($subjectId) || $subjectId === '' || $subjectId === null || $subjectId === '0') {
                            $missing[] = "第{$period}节{$weekDayName}";
                        }
                    }
                }
                
                if (!empty($missing)) {
                    // Only show first few missing items to avoid long error message
                    if (count($missing) <= 3) {
                        $displayMissing = implode('、', $missing);
                    } else {
                        $displayMissing = implode('、', array_slice($missing, 0, 3)) . '等' . count($missing) . '处';
                    }
                    $fail('请填写完整：' . $displayMissing);
                }

            }
        ]);

    }
    
    public function configure(): static
    {
        parent::configure();
        
        // Add additional configurations here
        $this->setLocale();
        
        return $this;
    }

    /**
     * Set the application locale
     */
    protected function setLocale(): void
    {
        $locale = session('locale', config('app.locale'));
        
        // If locale is not supported, fallback to English
        if (!in_array($locale, $this->supportedLocales)) {
            $locale = 'en';
        }
        
        app()->setLocale($locale);
    }

    /**
     * Get current locale
     */
    public function getCurrentLocale(): string
    {
        return app()->getLocale();
    }

    /**
     * Check if locale is supported
     */
    public function isLocaleSupported(string $locale): bool
    {
        return in_array($locale, $this->supportedLocales);
    }

    /**
     * Set week days mapping
     */
    public function weekDays(array $weekDays): static
    {
        $this->weekDays = $weekDays;

        return $this;
    }

    /**
     * Get week days mapping
     */
    public function getWeekDays(): array
    {
        return $this->weekDays;
    }

    /**
     * Set subjects options
     */
    public function subjects(array $subjects): static
    {
        $this->subjects = $subjects;

        return $this;
    }

    /**
     * Get subjects options
     */
    public function getSubjects(): array
    {
        return $this->subjects;
    }

    /**
     * Set course time config
     */
    public function courseTimeConfig(array $config): static
    {
        $this->courseTimeConfig = $config;

        return $this;
    }

    /**
     * Get course time config
     */
    public function getCourseTimeConfig(): array
    {
        return $this->courseTimeConfig;
    }

    /**
     * 获取课程时间配置（静态方法，用于获取默认配置）
     */
    // public static function getDefaultCourseTimeConfig(): array
    // {
    //     return config('courseTime', [
    //         1  => ['start_time' => '07:50', 'end_time' => '08:35'],
    //         2  => ['start_time' => '08:45', 'end_time' => '09:30'],
    //         3  => ['start_time' => '09:50', 'end_time' => '10:35'],
    //         4  => ['start_time' => '10:45', 'end_time' => '11:30'],
    //         5  => ['start_time' => '14:00', 'end_time' => '14:45'],
    //         6  => ['start_time' => '14:55', 'end_time' => '15:40'],
    //         7  => ['start_time' => '15:50', 'end_time' => '16:35'],
    //         8  => ['start_time' => '19:00', 'end_time' => '19:45'],
    //         9  => ['start_time' => '19:55', 'end_time' => '20:40'],
    //         10 => ['start_time' => '20:50', 'end_time' => '21:35'],
    //     ]);
    // }
}
