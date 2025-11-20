@once
<style>
    .week-course-picker {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: white;
        overflow-x: auto;
        max-width: 100%;
        font-size: 14px;
    }
    .week-course-picker table {
        width: 100%;
        border-collapse: collapse;
    }
    .week-course-picker th, 
    .week-course-picker td {
        border: 1px solid #e5e7eb;
        padding: 8px;
        text-align: center;
    }
    .week-course-picker th {
        background: #f9fafb;
        font-weight: 600;
        white-space: nowrap;
    }
    .week-course-picker td:first-child,
    .week-course-picker th:first-child {
        position: sticky;
        left: 0;
        background: white;
        z-index: 1;
        min-width: 120px;
        text-align: left;
    }
    .week-course-picker th:first-child {
        background: #f9fafb;
    }
    .week-course-picker .period-cell {
        font-weight: 500;
    }
    .week-course-picker .period-time {
        font-size: 12px;
        color: #6b7280;
        margin-top: 4px;
    }
    .week-course-picker select {
        width: 100%;
        padding: 4px 8px;
        border: 1px solid #d1d5db;
        border-radius: 4px;
        font-size: 13px;
        background: white;
        cursor: pointer;
    }
    .week-course-picker select:focus {
        outline: none;
        border-color: #3b82f6;
        ring: 2px;
        ring-color: #3b82f6;
    }
    .week-course-picker select option {
        padding: 4px;
    }
</style>
@endonce

<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    <div
        x-data="{
            scheduleJson: $wire.$entangle('{{ $getStatePath() }}', true),
            scheduleObj: {},
            subjects: @js($field->getSubjects()),
            init() {
                // Load initial schedule
                this.updateFromJson();
                // Watch for external changes
                this.$watch('scheduleJson', () => this.updateFromJson());
            },
            updateFromJson() {
                try {
                    this.scheduleObj = this.scheduleJson ? JSON.parse(this.scheduleJson) : {};
                } catch (e) {
                    this.scheduleObj = {};
                }
            },
            updateJson() {
                this.scheduleJson = JSON.stringify(this.scheduleObj);
            },
            getSubjectId(period, weekDay) {
                const key = `${period}-${weekDay}`;
                return this.scheduleObj[key] || '';
            },
            setSubject(period, weekDay, subjectId) {
                const key = `${period}-${weekDay}`;
                if (subjectId) {
                    this.scheduleObj[key] = subjectId;
                } else {
                    delete this.scheduleObj[key];
                }
                this.updateJson();
            }
        }"
        class="week-course-picker"
    >
        <table>
            <thead>
                <tr>
                    <th>节次\星期</th>
                    @php
                        $weekDays = $field->getWeekDays();
                    @endphp
                    @foreach($weekDays as $day)
                        <th>{{ $day }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @php
                    $courseTimeConfig = $field->getCourseTimeConfig();
                    $subjects = $field->getSubjects();
                @endphp
                @foreach($courseTimeConfig as $period => $timeInfo)
                    @php
                        $timeRange = $timeInfo ? ($timeInfo['start_time'] . ' - ' . $timeInfo['end_time']) : '';
                    @endphp
                    <tr>
                        <td class="period-cell">
                            <div>第{{ $period }}节</div>
                            @if($timeRange)
                                <div class="period-time">{{ $timeRange }}</div>
                            @endif
                        </td>
                        @foreach($weekDays as $weekDayIndex => $weekDay)
                            <td>
                                <select
                                    :value="getSubjectId({{ $period }}, {{ $weekDayIndex }})"
                                    @change="setSubject({{ $period }}, {{ $weekDayIndex }}, $event.target.value)"
                                >
                                    <option value="">—</option>
                                    @foreach($subjects as $subjectId => $subjectName)
                                        <option value="{{ $subjectId }}">{{ $subjectName }}</option>
                                    @endforeach
                                </select>
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-dynamic-component>
