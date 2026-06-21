<?php

namespace Database\Seeders;

use App\Models\CertificateType;
use App\Models\CertificateTemplate;
use Illuminate\Database\Seeder;

class CertificateTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'شهادة العمل',
                'slug' => 'work-certificate',
                'description' => 'شهادة تثبت عمل الموظف بالمحكمة',
            ],
            [
                'name' => 'شهادة الأجرة',
                'slug' => 'salary-certificate',
                'description' => 'شهادة بأجرة الموظف الشهرية',
            ],
            [
                'name' => 'شهادة إدارية',
                'slug' => 'administrative-certificate',
                'description' => 'شهادة إدارية عامة',
            ],
            [
                'name' => 'شهادة استئناف العمل',
                'slug' => 'work-resumption-certificate',
                'description' => 'شهادة استئناف العمل بعد إجازة',
            ],
            [
                'name' => 'إشعار بالتغيب',
                'slug' => 'absence-notice',
                'description' => 'إشعار رسمي بتغيب الموظف',
            ],
            [
                'name' => 'طلب إذن بالتغيب',
                'slug' => 'absence-request',
                'description' => 'طلب رسمي للتغيب',
            ],
            [
                'name' => 'ورقة الإرسال',
                'slug' => 'delivery-note',
                'description' => 'ورقة إرسال رسمية',
            ],
            [
                'name' => 'ورقة الحضور',
                'slug' => 'attendance-sheet',
                'description' => 'ورقة تسجيل الحضور',
            ],
            [
                'name' => 'الشهادة الجماعية للخدمة',
                'slug' => 'collective-service-certificate',
                'description' => 'شهادة جماعية بسنوات الخدمة',
            ],
        ];

        $templates = [
            'work-certificate' => '<h2>شهادة العمل</h2>
                    <p>يشهد هذا المكتب بأن السيد/ة <strong>{{nom}}</strong> برقم التأجير <strong>{{matricule}}</strong> ورقم البطاقة الوطنية <strong>{{cin}}</strong> يشغل حاليا منصب <strong>{{fonction}}</strong> بمصلحة <strong>{{service}}</strong> بالمحكمة الابتدائية.</p>
                    <p>وقد تم توظيفه بتاريخ <strong>{{date_embauche}}</strong>، ويعمل بانتظام حتى تاريخ تحرير هذه الشهادة.</p>
                    <p>وتسلم هذه الشهادة بناء على طلبه للعمل بها لدى الجهات المعنية.</p>',
                
            'salary-certificate' => '<h2>شهادة الأجرة</h2>
                    <p>تشهد هذه المحكمة بأن السيد/ة <strong>{{nom}}</strong> برقم التأجير <strong>{{matricule}}</strong> يشغل وظيفة <strong>{{fonction}}</strong> بمصلحة <strong>{{service}}</strong>.</p>
                    <p>ويتقاضى الأجرة الشهرية وفقا للسلم <strong>{{grade}}</strong> طبقا للوائح الأجرة المعتمدة لدى إدارة المحكمة.</p>
                    <p>وهذه الشهادة صدرت للعرض على من يهمه الأمر.</p>',
                
            'administrative-certificate' => '<h2>شهادة إدارية</h2>
                    <p>تشهد هذه المحكمة بأن السيد/ة <strong>{{nom}}</strong> برقم التأجير <strong>{{matricule}}</strong> حامل/ة بطاقة التعريف الوطنية رقم <strong>{{cin}}</strong> يعمل بوظيفة <strong>{{fonction}}</strong> بمصلحة <strong>{{service}}</strong>.</p>
                    <p>وحالته الإدارية هي <strong>{{statut_administratif}}</strong>، وتحررت هذه الشهادة بتاريخ <strong>{{date}}</strong>.</p>
                    <p>وهذه الشهادة صالحة للاستخدام الإداري فقط.</p>',
                
            'work-resumption-certificate' => '<h2>شهادة استئناف العمل</h2>
                    <p>تشهد هذه المحكمة بأن السيد/ة <strong>{{nom}}</strong> برقم التأجير <strong>{{matricule}}</strong> سيستأنف عمله ابتداءً من تاريخ <strong>{{date}}</strong> بعد انتهاء فترة الغياب المصرح بها.</p>
                    <p>وقد سبق أن شغل الوظيفة في مصلحة <strong>{{service}}</strong> بالترخيص الإداري.</p>',
                
            'absence-notice' => '<h2>إشعار بالتغيب</h2>
                    <p>إلى من يهمه الأمر،</p>
                    <p>يُعلم أن السيد/ة <strong>{{nom}}</strong> برقم التأجير <strong>{{matricule}}</strong> تغيب عن عمله بتاريخ <strong>{{date}}</strong> من دون ترخيص سابق.</p>
                    <p>ويقدم هذا الإشعار لاتخاذ الإجراءات الإدارية اللازمة.</p>',
                
            'absence-request' => '<h2>طلب إذن بالتغيب</h2>
                    <p>أتقدم أنا السيد/ة <strong>{{nom}}</strong> برقم التأجير <strong>{{matricule}}</strong> بطلب إذن للتغيب عن العمل بتاريخ <strong>{{date}}</strong> لأسباب خاصة.</p>
                    <p>وأتعهد بتقديم الوثائق المطلوبة عند طلبها.</p>',
                
            'delivery-note' => '<h2>ورقة الإرسال</h2>
                    <p>إلى السيد/ة المعني/ة بالأمر،</p>
                    <p>يرفق بهذه الورقة المستندات المتعلقة بالسيد/ة <strong>{{nom}}</strong> برقم التأجير <strong>{{matricule}}</strong> إلى الجهة المختصة.</p>
                    <p>تاريخ الإرسال: <strong>{{date}}</strong>.</p>',
                
            'attendance-sheet' => '<h2>ورقة الحضور</h2>
                    <p>تم تسجيل حضور السيد/ة <strong>{{nom}}</strong> برقم التأجير <strong>{{matricule}}</strong> بوظيفة <strong>{{fonction}}</strong> بمصلحة <strong>{{service}}</strong> بتاريخ <strong>{{date}}</strong>.</p>
                    <p>وهذا التسجيل صادر عن إدارة المحكمة.</p>',
                
            'collective-service-certificate' => '<h2>الشهادة الجماعية للخدمة</h2>
                    <p>تشهد هذه المحكمة بأن السيد/ة <strong>{{nom}}</strong> برقم التأجير <strong>{{matricule}}</strong> يعمل بالمحكمة منذ تاريخ <strong>{{date_embauche}}</strong> ويستمر في العمل إلى غاية تاريخ تحرير هذه الشهادة.</p>
                    <p>وقد قُدمت هذه الشهادة لأغراض التأكيد على مدة الخدمة.</p>',
        ];

        foreach ($types as $type) {
            $certificateType = CertificateType::updateOrCreate(
                ['slug' => $type['slug']],
                [
                    'name' => $type['name'],
                    'description' => $type['description'],
                ]
            );

            if (isset($templates[$type['slug']])) {
                CertificateTemplate::updateOrCreate(
                    ['certificate_type_id' => $certificateType->id],
                    ['content' => $templates[$type['slug']]]
                );
            }
        }
    }
}
