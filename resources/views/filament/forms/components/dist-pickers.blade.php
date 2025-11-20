@php
    $region = $getRegionFields();
    [$provinceField, $cityField, $districtField] = array_pad($region, 3, null);
    [$lngField, $latField] = array_pad($getCoordinateFields(), 2, null);
    $detailField = $getDetailField();
    $height = $getMapHeight();
    $tencentKey = config('services.tencent_map.key') ?? env('TENCENT_MAP_KEY','OB4BZ-D4W3U-B7VVO-4PJWW-6TKDJ-WPB77');
    
    // 获取表单数据中的初始值
    try {
        $form = method_exists($field, 'getForm') ? $field->getForm() : null;
        $formData = $form?->getState() ?? [];
    } catch (\Exception $e) {
        $formData = [];
    }
    
    try {
        $record = method_exists($field, 'getRecord') ? $field->getRecord() : null;
    } catch (\Exception $e) {
        $record = null;
    }
    
    $provinceValue = $formData[$provinceField] ?? $record?->{$provinceField} ?? old($provinceField) ?? '';
    $cityValue = $formData[$cityField] ?? $record?->{$cityField} ?? old($cityField) ?? '';
    $districtValue = $formData[$districtField] ?? $record?->{$districtField} ?? old($districtField) ?? '';
    $detailValue = $detailField ? ($formData[$detailField] ?? $record?->{$detailField} ?? old($detailField) ?? '') : '';
    $lngValue = $lngField ? ($formData[$lngField] ?? $record?->{$lngField} ?? old($lngField) ?? '') : '';
    $latValue = $latField ? ($formData[$latField] ?? $record?->{$latField} ?? old($latField) ?? '') : '';
@endphp

@once
    @php
        $cityJsonPath = $field->getCityJsonPath();
        $cityJson = is_file($cityJsonPath) ? file_get_contents($cityJsonPath) : '[]';
    @endphp
    <script id="city-data-json" type="application/json">{!! $cityJson !!}</script>
    
@endonce

<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
<div
    x-data="{
        provinceField: @js($provinceField),
        cityField: @js($cityField),
        districtField: @js($districtField),
        detailField: @js($detailField),
        lngField: @js($lngField),
        latField: @js($latField),

        provinceValue: @js($provinceValue),
        cityValue: @js($cityValue),
        districtValue: @js($districtValue),
        qqMap: null,
        marker: null,
        geocoder: null,

        init() {
            this.initializeData();
            
            // 地图初始化（只需要初始化一次）
            if (!this.qqMap) {
                this.ensureQQMap().then(() => {
                    const containerId = 'amap-container-{{ $getId() }}';
                    const container = document.getElementById(containerId);
                    if (!container) return;
                    
                    const defaultLng = parseFloat(this.$refs.bind_lng?.value || this.$refs.lng?.value || '116.397128') || 116.397128;
                    const defaultLat = parseFloat(this.$refs.bind_lat?.value || this.$refs.lat?.value || '39.916527') || 39.916527;
                    const center = new qq.maps.LatLng(defaultLat, defaultLng);
                    this.qqMap = new qq.maps.Map(container, { center, zoom: 12 });
                    
                    // 初始化地理编码服务
                    this.geocoder = new qq.maps.Geocoder();
                    
                    // 使用 setComplete 设置回调函数
                    this.geocoder.setComplete((poi) => {
                        if (!poi || !poi.detail) return;
                        
                        if (poi.detail.location) {
                            const location = poi.detail.location;
                            const lat = location.lat;
                            const lng = location.lng;
                            
                            if (lat != null && lng != null) {
                                this.setMarker(lng, lat);
                                this.syncField(this.lngField, lng);
                                this.syncField(this.latField, lat);
                                if (this.$refs.lng) this.$refs.lng.value = lng;
                                if (this.$refs.lat) this.$refs.lat.value = lat;
                                
                                // 设置地图中心并放大到最大
                                this.qqMap.setCenter(location);
                                this.qqMap.setZoom(17);
                            }
                        } else if (poi.detail.pointx && poi.detail.pointy) {
                            // 备用方案：如果 location 不存在，使用 pointx/pointy
                            const lng = parseFloat(poi.detail.pointx);
                            const lat = parseFloat(poi.detail.pointy);
                            
                            if (!isNaN(lng) && !isNaN(lat)) {
                                const location = new qq.maps.LatLng(lat, lng);
                                this.setMarker(lng, lat);
                                this.syncField(this.lngField, lng);
                                this.syncField(this.latField, lat);
                                if (this.$refs.lng) this.$refs.lng.value = lng;
                                if (this.$refs.lat) this.$refs.lat.value = lat;
                                
                                // 设置地图中心并放大到最大
                                this.qqMap.setCenter(location);
                                this.qqMap.setZoom(17);
                            }
                        }
                    });

                    this.setMarker(defaultLng, defaultLat);

                    qq.maps.event.addListener(this.qqMap, 'click', (ev) => {
                        const lat = ev.latLng?.lat || ev.latLng?.getLat?.();
                        const lng = ev.latLng?.lng || ev.latLng?.getLng?.();
                        if (lat == null || lng == null) return;
                        this.setMarker(lng, lat);
                        this.syncField(this.lngField, lng);
                        this.syncField(this.latField, lat);
                        if (this.$refs.lng) this.$refs.lng.value = lng;
                        if (this.$refs.lat) this.$refs.lat.value = lat;
                    });
                }).catch(() => {});
            }
            
            // 监听 Livewire 更新，在验证失败后重新初始化数据
            if (typeof Livewire !== 'undefined') {
                document.addEventListener('livewire:init', () => {
                    Livewire.hook('morph.updated', () => {
                        this.$nextTick(() => {
                            // 只重新初始化数据，不重新初始化地图
                            this.initializeData();
                        });
                    });
                });
            }
        },

        initializeData() {
            this.ensureCityData();
            
            // 确保 CityData 加载后再填充
            this.$nextTick(() => {
                // 先填充省份选项
                this.populateProvinces();
                
                // 再初始化已保存的值
                this.$nextTick(() => {
                    // 如果已有省份值，填充城市和区县
                    if (this.provinceValue && this.$refs.province) {
                        this.$refs.province.value = this.provinceValue;
                        this.populateCities(this.provinceValue);
                        
                        this.$nextTick(() => {
                            if (this.cityValue && this.$refs.city) {
                                this.$refs.city.value = this.cityValue;
                                this.populateDistricts(this.provinceValue, this.cityValue);
                                
                                this.$nextTick(() => {
                                    if (this.districtValue && this.$refs.district) {
                                        this.$refs.district.value = this.districtValue;
                                    }
                                });
                            }
                        });
                    }
                    
                    // 更新隐藏字段的值
                    if (this.$refs.bind_province) this.$refs.bind_province.value = this.provinceValue || '';
                    if (this.$refs.bind_city) this.$refs.bind_city.value = this.cityValue || '';
                    if (this.$refs.bind_district) this.$refs.bind_district.value = this.districtValue || '';
                    if (this.$refs.bind_detail) this.$refs.bind_detail.value = @js($detailValue) || '';
                    if (this.$refs.bind_lng) this.$refs.bind_lng.value = @js($lngValue) || '';
                    if (this.$refs.bind_lat) this.$refs.bind_lat.value = @js($latValue) || '';
                });
            });
        },

        syncField(field, value) {
            if (!field) return;
            // 更新隐藏字段的值，这些字段会在表单提交时被包含
            const refName = this.getBindRefName(field);
            const el = this.$refs[refName];
            if (el) {
                el.value = value ?? '';
                // 触发 input 和 change 事件，让表单系统知道值已更新
                el.dispatchEvent(new Event('input', { bubbles: true, cancelable: true }));
                el.dispatchEvent(new Event('change', { bubbles: true, cancelable: true }));
            }
        },

        getBindRefName(field) {
            if (field === this.provinceField) return 'bind_province';
            if (field === this.cityField) return 'bind_city';
            if (field === this.districtField) return 'bind_district';
            if (field === this.detailField) return 'bind_detail';
            if (field === this.lngField) return 'bind_lng';
            if (field === this.latField) return 'bind_lat';
            return '';
        },

        setMarker(lng, lat) {
            if (!this.qqMap) return;
            const pos = new qq.maps.LatLng(lat, lng);
            if (this.marker) {
                this.marker.setPosition(pos);
            } else {
                this.marker = new qq.maps.Marker({ position: pos, map: this.qqMap });
            }
            this.qqMap.setCenter(pos);
        },

        onProvinceChange(e) {
            const value = e.target.value;
            this.provinceValue = value;
            this.syncField(this.provinceField, value);
            this.populateCities(value);
            this.cityValue = '';
            this.districtValue = '';
            this.$refs.city.value = '';
            this.$refs.district.value = '';
            this.syncField(this.cityField, '');
            this.syncField(this.districtField, '');
        },

        onCityChange(e) {
            const value = e.target.value;
            this.cityValue = value;
            this.syncField(this.cityField, value);
            this.populateDistricts(this.provinceValue, value);
            this.districtValue = '';
            this.$refs.district.value = '';
            this.syncField(this.districtField, '');
        },

        onDistrictChange(e) {
            const value = e.target.value;
            this.districtValue = value;
            this.syncField(this.districtField, value);
            
            // 选择区县后自动搜索定位（静默模式，不显示错误提示）
            if (value && this.provinceValue && this.cityValue) {
                this.$nextTick(() => {
                    this.searchAddress(true);
                });
            }
        },

        populateProvinces() {
            if (!this.$refs.province) {
                // 如果 ref 不存在，稍后重试
                setTimeout(() => this.populateProvinces(), 100);
                return;
            }
            
            // 确保数据已加载
            this.ensureCityData();
            
            const provinces = (window.CityData && Array.isArray(window.CityData)) ? window.CityData : [];
            
            if (provinces.length === 0) {
                // 如果数据还没加载，稍后重试
                setTimeout(() => this.populateProvinces(), 100);
                return;
            }
            
            this.fillSelect(this.$refs.province, provinces.map(p => {
                if (p && p.text) {
                    return { value: p.text, label: p.text };
                }
                return null;
            }).filter(p => p !== null));
        },

        populateCities(provinceName) {
            if (!this.$refs.city) return;
            const provinces = (window.CityData && Array.isArray(window.CityData)) ? window.CityData : [];
            const province = provinces.find(p => p && p.text === provinceName);
            const cities = (province && Array.isArray(province.children)) ? province.children : [];
            this.fillSelect(this.$refs.city, cities.map(c => {
                if (c && c.text) {
                    return { value: c.text, label: c.text };
                }
                return null;
            }).filter(c => c !== null));
            if (this.$refs.district) {
                this.fillSelect(this.$refs.district, []);
            }
        },

        populateDistricts(provinceName, cityName) {
            if (!this.$refs.district) return;
            const provinces = (window.CityData && Array.isArray(window.CityData)) ? window.CityData : [];
            const province = provinces.find(p => p && p.text === provinceName);
            if (!province || !Array.isArray(province.children)) return;
            const city = province.children.find(c => c && c.text === cityName);
            const districts = (city && Array.isArray(city.children)) ? city.children : [];
            this.fillSelect(this.$refs.district, districts.map(d => {
                if (d && d.text) {
                    return { value: d.text, label: d.text };
                }
                return null;
            }).filter(d => d !== null));
        },

        fillSelect(select, rows) {
            if (!select) return;
            const first = select.querySelector('option');
            select.innerHTML = '';
            if (first) select.appendChild(first);
            if (Array.isArray(rows)) {
                rows.forEach(r => {
                    if (r && r.value !== undefined) {
                        const opt = document.createElement('option');
                        opt.value = r.value;
                        opt.textContent = r.label || r.value;
                        select.appendChild(opt);
                    }
                });
            }
        },

        ensureCityData() {
            if (window.CityData && Array.isArray(window.CityData) && window.CityData.length > 0) return;
            const el = document.getElementById('city-data-json');
            if (!el) {
                console.warn('City data JSON element not found');
                window.CityData = [];
                return;
            }
            try {
                const data = JSON.parse(el.textContent || '[]');
                if (Array.isArray(data) && data.length > 0) {
                    window.CityData = data;
                } else {
                    console.warn('City data is empty or invalid');
                    window.CityData = [];
                }
            } catch (e) {
                console.error('Failed to parse city data:', e);
                window.CityData = [];
            }
        },

        ensureQQMap() {
            if (window.qq?.maps) return Promise.resolve(window.qq.maps);
            const key = @js($tencentKey);
            if (!key) return Promise.reject('TENCENT_MAP_KEY is not set');
            return new Promise((resolve, reject) => {
                const cbName = 'qqMapInit_' + Math.random().toString(36).slice(2);
                window[cbName] = () => resolve(window.qq.maps);
                const s = document.createElement('script');
                s.src = `https://map.qq.com/api/js?v=2.exp&key=${key}&callback=${cbName}`;
                s.onerror = reject;
                document.head.appendChild(s);
            });
        },

        searchAddress(silent = false) {
            if (!this.qqMap || !this.geocoder) {
                if (!silent) {
                    alert('地图未初始化，请稍候再试');
                }
                return;
            }

            // 检查省市区是否有值
            if (!this.provinceValue || !this.cityValue || !this.districtValue) {
                if (!silent) {
                    alert('请先选择省、市、区');
                }
                return;
            }

            // 拼接完整地址
            const parts = [];
            if (this.provinceValue) parts.push(this.provinceValue);
            if (this.cityValue) parts.push(this.cityValue);
            if (this.districtValue) parts.push(this.districtValue);
            if (this.$refs.detail?.value) parts.push(this.$refs.detail.value);
            
            const fullAddress = parts.join('');
            
            if (!fullAddress) {
                if (!silent) {
                    alert('请至少选择一个省市区或输入详细地址');
                }
                return;
            }

            // 使用地理编码服务搜索地址
            this.geocoder.getLocation(fullAddress);
        },
    }"
    x-init="init()"
    class="space-y-3"
>
    <div class="space-y-2">
        <div class="grid grid-cols-3 gap-2">
            <div>
                <x-filament::input.wrapper>
                    <x-filament::input.select x-ref="province" x-bind:value="provinceValue" @change="onProvinceChange($event)">
                        <option value="">请选择省份</option>
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </div>
            <div>
                <x-filament::input.wrapper>
                    <x-filament::input.select x-ref="city" x-bind:value="cityValue" @change="onCityChange($event)">
                        <option value="">请选择城市</option>
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </div>
            <div>
                <x-filament::input.wrapper>
                    <x-filament::input.select x-ref="district" x-bind:value="districtValue" @change="onDistrictChange($event)">
                        <option value="">请选择区县</option>
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </div>
        </div>
        @if ($detailField)
            <div>
                <div class="flex gap-2">
                    <div class="flex-1">
                        <x-filament::input.wrapper>
                            <x-filament::input
                                type="text"
                                x-ref="detail"
                                placeholder="请输入详细地址"
                                @input="syncField(detailField, $event.target.value)"
                                @keyup.enter="searchAddress()"
                            />
                        </x-filament::input.wrapper>
                    </div>
                    
                    <button @click="searchAddress()" class="fi-color fi-color-primary fi-bg-color-600 hover:fi-bg-color-500 dark:fi-bg-color-600 dark:hover:fi-bg-color-500 fi-text-color-0 hover:fi-text-color-0 dark:fi-text-color-0 dark:hover:fi-text-color-0 fi-btn fi-size-sm" type="button" >
                        搜索
                    
                    </button>
                </div>
            </div>
        @endif
        <div class="grid grid-cols-2 gap-2">
            <div>
                <x-filament::input.wrapper>
                    <x-filament::input
                        type="text"
                        x-ref="lng"
                        placeholder="经度"
                        @input="syncField(lngField, $event.target.value)"
                    />
                </x-filament::input.wrapper>
            </div>
            <div>
                <x-filament::input.wrapper>
                    <x-filament::input
                        type="text"
                        x-ref="lat"
                        placeholder="纬度"
                        @input="syncField(latField, $event.target.value)"
                    />
                </x-filament::input.wrapper>
            </div>
        </div>
    </div>

    <div class="rounded border" style="height: {{ $height }}px;">
        <div id="amap-container-{{ $getId() }}" style="height: 100%;"></div>
    </div>

    {{-- Hidden bindings for form submission --}}
    @if ($provinceField)
        <input type="hidden" x-ref="bind_province" name="{{ $provinceField }}" value="{{ $provinceValue }}">
    @endif
    @if ($cityField)
        <input type="hidden" x-ref="bind_city" name="{{ $cityField }}" value="{{ $cityValue }}">
    @endif
    @if ($districtField)
        <input type="hidden" x-ref="bind_district" name="{{ $districtField }}" value="{{ $districtValue }}">
    @endif
    @if ($detailField)
        <input type="hidden" x-ref="bind_detail" name="{{ $detailField }}" value="{{ $detailValue }}">
    @endif
    @if ($lngField)
        <input type="hidden" x-ref="bind_lng" name="{{ $lngField }}" value="{{ $lngValue }}">
    @endif
    @if ($latField)
        <input type="hidden" x-ref="bind_lat" name="{{ $latField }}" value="{{ $latValue }}">
    @endif

    <template x-if="false">
        <span><!-- keep alpine happy --></span>
    </template>
</div>

</x-dynamic-component>




