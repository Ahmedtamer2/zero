<?php
namespace App\Filament\Admin\Pages;

use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Pages\Page;
use Filament\Notifications\Notification;


class SettingsPage extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
protected static ?string $navigationGroup = 'System Managmet';
    protected static ?string $navigationLabel = 'Settings';
    protected static ?string $navigationIcon = 'heroicon-o-cog';
    protected static ?int $navigationSort = 1;
    protected static bool $shouldRegisterNavigation = true;
    protected static string $view = 'filament.pages.settings-page';

    public ?array $data = [];

    public function mount(): void
{
    $this->form->fill([
        'data' => Setting::first()?->toArray() ?? []
    ]);
}

    protected function getFormSchema(): array
    {
        return [
            Tabs::make('Settings')
                ->tabs([
                    Tabs\Tab::make('من نحن')
                        ->schema([
                            Textarea::make('data.about_us')->label('النص التعريفي'),
                            FileUpload::make('data.about_us_image')->label('صورة من نحن')->image(),
                            TextInput::make('data.join_team_link')->label('رابط انضم للفريق'),
                        ]),
                    Tabs\Tab::make('التطبيقات')
                        ->schema([
                            TextInput::make('data.app_android_link')->label('رابط تحميل أندرويد'),
                            FileUpload::make('data.app_android_image')->label('صورة أندرويد')->image(),
                            TextInput::make('data.app_ios_link')->label('رابط تحميل أبل'),
                            FileUpload::make('data.app_ios_image')->label('صورة أبل')->image(),
                        ]),
                    Tabs\Tab::make('التواصل')
                        ->schema([
                            TextInput::make('data.email')->label('البريد الإلكتروني'),
                            TextInput::make('data.phone')->label('رقم الهاتف'),
                        ]),
                    Tabs\Tab::make('السوشيال ميديا')
                        ->schema([
                            TextInput::make('data.facebook')->label('فيسبوك'),
                            TextInput::make('data.instagram')->label('إنستجرام'),
                            TextInput::make('data.twitter')->label('تويتر'),
                            TextInput::make('data.youtube')->label('يوتيوب'),
                        ]),
                ]),
        ];
    }

public function save(): void
{
    $settings = Setting::first() ?? new Setting();
    $settings->fill($this->form->getState()['data']);
    $settings->save();

    Notification::make()
        ->title('تم الحفظ')
        ->body('تم حفظ الإعدادات بنجاح')
        ->success()
        ->send();
}

}
