<?php

declare(strict_types=1);

namespace App\Filament\Resources\Articles\Schemas;

use App\Filament\Infolists\Components\AlertEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ArticleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                AlertEntry::make('status_alert')
                    ->softColor()
                    ->state(function ($record): array {
                        $alerts = [
                            [
                                'style' => $record->status ? 'success' : 'warning',
                                'title' => $record->status ? '已发布' : '草稿状态',
                                'message' => $record->status
                                    ? '该文章已对前端可见。'
                                    : '该文章尚未发布，请在编辑后更新发布状态。',
                            ],
                        ];

                        if ($record->is_sale) {
                            $alerts[] = [
                                'style' => 'info',
                                'title' => '付费内容',
                                'message' => sprintf(
                                    '当前售价：%s 元，会员价：%s 元。',
                                    $record->sale_price ?? '—',
                                    $record->sale_price_vip ?? '—'
                                ),
                            ];
                        }

                        return $alerts;
                    }),

                Section::make('基础信息')
                    ->schema([
                        Grid::make([
                            'default' => 1,
                            'sm' => 2,
                            'lg' => 3,
                        ])
                            ->schema([
                                TextEntry::make('id')
                                    ->label('ID'),
                                TextEntry::make('title')
                                    ->label('标题')
                                    ->placeholder('—'),
                                TextEntry::make('title_as')
                                    ->label('备用标题')
                                    ->placeholder('—'),
                                TextEntry::make('writer')
                                    ->label('作者')
                                    ->placeholder('—'),
                                TextEntry::make('cat_id')
                                    ->label('分类 ID')
                                    ->placeholder('—'),
                                TextEntry::make('store_id')
                                    ->label('店铺 ID')
                                    ->placeholder('—'),
                                TextEntry::make('click')
                                    ->label('点击量')
                                    ->placeholder('0'),
                                TextEntry::make('keywords')
                                    ->label('关键词')
                                    ->placeholder('—'),
                                TextEntry::make('seotitle')
                                    ->label('SEO 标题')
                                    ->placeholder('—'),
                                TextEntry::make('description')
                                    ->label('摘要')
                                    ->placeholder('—'),
                            ]),
                    ]),

                Section::make('状态信息')
                    ->schema([
                        Grid::make([
                            'default' => 1,
                            'sm' => 2,
                            'lg' => 4,
                        ])
                            ->schema([
                                TextEntry::make('status')
                                    ->label('发布状态')
                                    ->formatStateUsing(fn (bool $state): string => $state ? '已发布' : '草稿'),
                                TextEntry::make('is_top')
                                    ->label('置顶')
                                    ->formatStateUsing(fn (bool $state): string => $state ? '是' : '否'),
                                TextEntry::make('is_hot')
                                    ->label('热门')
                                    ->formatStateUsing(fn (bool $state): string => $state ? '是' : '否'),
                                TextEntry::make('is_new')
                                    ->label('最新')
                                    ->formatStateUsing(fn (bool $state): string => $state ? '是' : '否'),
                                TextEntry::make('tuijian')
                                    ->label('推荐')
                                    ->formatStateUsing(fn (bool $state): string => $state ? '已推荐' : '未推荐'),
                                TextEntry::make('is_file')
                                    ->label('附带文件')
                                    ->formatStateUsing(fn (bool $state): string => $state ? '是' : '否'),
                                TextEntry::make('is_sale')
                                    ->label('付费')
                                    ->formatStateUsing(fn (bool $state): string => $state ? '是' : '否'),
                                TextEntry::make('sale_price')
                                    ->label('售价 (元)')
                                    ->formatStateUsing(fn ($state): string => $state !== null ? (string) $state : '—'),
                                TextEntry::make('sale_price_vip')
                                    ->label('会员价 (元)')
                                    ->formatStateUsing(fn ($state): string => $state !== null ? (string) $state : '—'),
                            ]),
                    ]),

                Section::make('文章内容')
                    ->schema([
                        TextEntry::make('contents')
                            ->label('正文')
                            ->placeholder('暂无正文')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}


