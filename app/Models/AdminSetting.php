<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminSetting extends Model
{
    //
    protected $guarded = [];

    protected $fillable = [
        'group_name',
        'slug',
        'value',
    ];
    /**
     * 根据键获取设置值
     */
    public static function get(string $slug, $default = null)
    {
        $setting = static::where('slug', $slug)->first();
        
        if (!$setting) {
            return $default;
        }

        return static::castValue($setting->value, $setting->type);
    }

    /**
     * 设置配置值
     */
    public static function set(string $slug, $value, string $type = 'string'): void
    {
        static::updateOrCreate(
            ['slug' => $slug],
            [
                'value' => is_array($value) ? json_encode($value) : $value,
            ]
        );
    }

    /**
     * 根据组获取设置
     */
    public static function getByGroup(string $group_name): array
    {
        return static::where('group_name', $group_name)
            ->get()
            ->mapWithKeys(function ($setting) {
                return [$setting->slug => static::castValue($setting->value, $setting->type)];
            })
            ->toArray();
    }
    /**
     * 按分组批量保存设置数据
     *
     * @param string $group 分组字段（对应表中的 group）
     * @param array $groupData 分组数据 [key => value]
     * @return bool
     */
    public static function groupSave(string $group_name, array $groupData): bool
    {
        if (empty($group_name)) {
            return false;
        }

        return static::getConnectionResolver()->connection()->transaction(function () use ($group_name, $groupData) {
            // 获取该分组下现有的所有key
            $existingKeys = static::where('group_name', $group_name)
                ->pluck('slug')
                ->toArray();

            // 需要删除的旧记录
            $toDelete = array_diff($existingKeys, array_keys($groupData));
            if (!empty($toDelete)) {
                static::where('group_name', $group_name)
                    ->whereIn('slug', $toDelete)
                    ->delete();
            }

            // 批量更新或创建记录
                foreach ($groupData as $slug => $value) {
                static::updateOrCreate(
                    ['slug' => $slug, 'group_name' => $group_name],
                    [
                        'value' => is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value,
                    ]
                );
            }
            return true;
        });
    }
        /**
     * 类型转换
     */
    protected static function castValue($value)
    {
        return is_array($value) ? json_decode($value, true) : $value;
    }
}
