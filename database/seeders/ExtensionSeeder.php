<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Extension;

class ExtensionSeeder extends Seeder
{
    public function run(): void
    {
        Extension::insert([
            [
                'id' => 1,
                'act' => 'tawk-chat',
                'name' => 'Tawk.to',
                'description' => 'Key location is shown below',
                'image' => 'tawky_big.png',
                'script' => '<script>
             var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
             (function(){
             var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
             s1.async=true;
             s1.src="https://embed.tawk.to/{{app_key}}";
             s1.charset="UTF-8";
             s1.setAttribute("crossorigin","*");
             s0.parentNode.insertBefore(s1,s0);
             })();
             </script>',
                            'shortcode' => json_encode([
                                'app_key' => [
                                    'title' => 'App Key',
                                    'value' => '------'
                                ]
                            ]),
                            'support' => 'twak.png',
                            'status' => 0,
                            'deleted_at' => null,
                        ],

                        [
                            'id' => 2,
                            'act' => 'google-recaptcha2',
                            'name' => 'Google Recaptcha 2',
                            'description' => 'Key location is shown below',
                            'image' => 'recaptcha3.png',
                            'script' => '<script src="https://www.google.com/recaptcha/api.js"></script>
             <div class="g-recaptcha" data-sitekey="{{site_key}}" data-callback="verifyCaptcha"></div>
             <div id="g-recaptcha-error"></div>',
                            'shortcode' => json_encode([
                                'site_key' => [
                                    'title' => 'Site Key',
                                    'value' => 'demo-site-key'
                                ],
                                'secret_key' => [
                                    'title' => 'Secret Key',
                                    'value' => 'demo-secret-key'
                                ]
                            ]),
                            'support' => 'recaptcha.png',
                            'status' => 0,
                            'deleted_at' => null,
                        ],

                        [
                            'id' => 3,
                            'act' => 'custom-captcha',
                            'name' => 'Custom Captcha',
                            'description' => 'Just put any random string',
                            'image' => 'customcaptcha.png',
                            'script' => null,
                            'shortcode' => json_encode([
                                'random_key' => [
                                    'title' => 'Random String',
                                    'value' => 'SecureString'
                                ]
                            ]),
                            'support' => 'na',
                            'status' => 0,
                            'deleted_at' => null,
                        ],

                        [
                            'id' => 4,
                            'act' => 'google-analytics',
                            'name' => 'Google Analytics',
                            'description' => 'Key location is shown below',
                            'image' => 'google_analytics.png',
                            'script' => '<script async src="https://www.googletagmanager.com/gtag/js?id={{measurement_id}}"></script>
                <script>
                window.dataLayer = window.dataLayer || [];
                function gtag(){dataLayer.push(arguments);}
                gtag("js", new Date());
                gtag("config", "{{measurement_id}}");
                </script>',
                            'shortcode' => json_encode([
                                'measurement_id' => [
                                    'title' => 'Measurement ID',
                                    'value' => '------'
                                ]
                            ]),
                            'support' => 'ganalytics.png',
                            'status' => 0,
                            'deleted_at' => null,
                        ],

                        [
                            'id' => 5,
                            'act' => 'fb-comment',
                            'name' => 'Facebook Comment',
                            'description' => 'Key location is shown below',
                            'image' => 'Facebook.png',
                            'script' => '<div id="fb-root"></div>
                <script async defer crossorigin="anonymous"
                src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v4.0&appId={{app_key}}&autoLogAppEvents=1"></script>',
                            'shortcode' => json_encode([
                                'app_key' => [
                                    'title' => 'App Key',
                                    'value' => '----'
                                ]
                            ]),
                            'support' => 'fb_com.png',
                            'status' => 0,
                            'deleted_at' => null,
                        ],
            ]);
    }
}