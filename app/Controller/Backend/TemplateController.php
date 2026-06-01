<?php

declare(strict_types=1);

namespace App\Controller\Backend;

use App\Controller\AbstractController;
use App\Model\Task;
use App\Model\Template;
use App\Request\TemplateAddRequest;
use App\Request\TemplateListRequest;
use App\Resource\TemplateCollection;
use App\Service\TemplateService;
use Hyperf\Di\Annotation\Inject;
use Hyperf\HttpServer\Contract\RequestInterface;
use Hyperf\HttpServer\Contract\ResponseInterface;
use Hyperf\Paginator\LengthAwarePaginator;
use Hyperf\Paginator\Paginator;
use Hyperf\View\RenderInterface;
use Hyperf\DbConnection\Db;

class TemplateController extends AbstractController
{
    /**
     * @Inject
     * @var TemplateService
     */
    private TemplateService $templateService;

    public function index(TemplateListRequest $request, ResponseInterface $response)
    {
        $data = $request->validated();
        $currentPage = intval($data['current_page'] ?? 1);
        $perPage = intval($data['per_page'] ?? 20);
        $isPublish = intval($data['is_publish'] ?? 0);

        $query = Template::query();
        if(isset($data['is_publish'])) {
            $query->where(['is_publish'=>$isPublish]);
        }
        $templates = $query->orderBy('buy_count','desc')->forPage($currentPage,$perPage)->get();
        $total = $query->count();
        $collection = (new TemplateCollection($templates))->withoutWrapping()->toArray();
        $paginator = new Paginator($collection['data'],$perPage,$currentPage);

        return $this->success([
            'list' => $paginator->getCollection(),
            'current_page' => $paginator->currentPage(),
            'per_page' => $paginator->perPage(),
            'total' => $total,
        ]);
    }

    public function add(TemplateAddRequest $request, ResponseInterface $response)
    {
        $data = $request->validated();
        $name = $data['name'];
        $price = $data['price'];
        $taskId = $data['task_id'];
        $desc = $data['desc'] ?? '';

        Db::beginTransaction();
        try{
            $template = $this->templateService->add($taskId,$name,$price,$desc);
            Db::commit();
            return $this->success($template);
        } catch(\Throwable $ex){
            Db::rollBack();
            return $this->error('添加失败');
        }
    }

    public function publish(RequestInterface $request, ResponseInterface $response)
    {
        $id = $request->post('id');
        try{
            $template = $this->templateService->publish($id);
            return $this->success($template);
        } catch(\Throwable $ex){
            Db::rollBack();
            return $this->error('操作失败');
        }
    }

    public function viewData(RequestInterface $request, ResponseInterface $response)
    {
        $id = $request->query('id');
        $task = Task::findOrFail($id);

        //$data = json_decode($task->preview_data);
        $data = [
            'basic' => [
                'name' => 'xx',
                'sex' => '男',
                'birth_date' => '1990.12.26',
                'age' => '33',
                'avatar' => '/qmjl/1015/images/man.png',
                'work_year' => '10年',
                'phone' => '13554672220',
                'email' => '673857675@qq.com',
                'marital_status' => '',
                'nation' => '汉',   // 民族
                'native_place' => '湖北',   //  籍贯
                'politics_status' => '团员',    // 政治面貌
            ],
            'job_intention' => [    // 求职意向
                'position' => 'php开发，golang开发',
                'place' => '武汉',
                'salary' => '面议',
                'entry_date' => '一个月内到岗',
            ],
            'educational_background' => [   // 教育经历
                [
                    'university_name' => 'xx大学',
                    'major' => 'xxx',
                    'start_time' => '2010-09',
                    'end_time' => '2014-07',
                    'degree' => '本科',
                    'desc' => '<p><strong>主修课程：</strong>123。</p>',
                ],
            ],
            'work_experience' => [      // 工作经历
                [
                    'company_name' => '武汉鸣鸾科技有限公司',
                    'position' => '猎星项目部负责人',
                    'start_time' => '2020-04',
                    'end_time' => '至今',
                    'desc' => '<ul><li>部门负责人，负责进度把控，任务分配</li><li>参与猎星招聘管理系统，简历解析服务，邮件扫描服务，日志服务等项目迭代，负责技术选型，模块设计，表结构设计，参与代码接口开发</li><li>负责项目运维，阿里云服务器管理，性能优化</li></ul>',
                ],
                [
                    'company_name' => '武汉尚德机构',
                    'position' => '后端开发',
                    'start_time' => '2018-04',
                    'end_time' => '2020-04',
                    'desc' => '<ul><li>尚德成长+微信小程序开发</li><li>webIm微信咨询请求收集分发平台开发</li></ul>',
                ],
                [
                    'company_name' => '深圳充电网科技有限公司',
                    'position' => '后端开发',
                    'start_time' => '2015-05',
                    'end_time' => '2018-04',
                    'desc' => '<ul><li>充电网App开发</li><li>充电网微信Saas平台开发</li></ul>',
                ],
            ],
            'project_experience' => [   // 项目经历
                [
                    'project_name' => '猎星招聘管理系统',
                    'role' => '项目负责人',
                    'start_time' => '2020-04',
                    'end_time' => '至今',
                    'desc' => '<ul>
                                <li>用elasticsearch作为搜索引擎，MySQL作为数据存储引擎,实现简历信息的复杂条件检索</li>
                                <li>利用阿里开源项目canal实现缓存同步一致性，根据mysql binlog日志的变动来更新缓存，将缓存业务与service分离，无需在代码中埋点更新缓存，只需要在异步任务中统一更新同步</li>
                                <li>rabbitmq实现异步消息队列，用到了延迟队列特性，利用web管理平台查看队列消费情况，随时调整消费者数量</li>
                                <li>采用prometheus和grafana部署监控，实时关注服务器运行状态，通过钉钉发送预警</li>
                                <li>为项目定制各种日志查看平台，包含接口请求日志，响应时间，debug追踪，用户操作日志，数据前后变化等等</li>
                                </ul>'
                ],
                [
                    'project_name' => '简历解析服务和邮件抓取服务',
                    'role' => '主程',
                    'start_time' => '2020-04',
                    'end_time' => '至今',
                    'desc' => '<ul>
                                <li>用yii2开发web服务接收用户简历，rabbitmq作为异步消息队列，使用Python脚本，nodejs服务，人脸识别服务等等作为转换工具，构建一套doc，docx，html，pdf，img等格式简历，转化为json数据的服务</li>
                                <li>用yii2开发web服务，读取企业用户的邮箱，筛选简历并入库到猎星招聘管理平台</></li>
                                </ul>'
                ],
                [
                    'project_name' => '尚德成长+',
                    'role' => '后端开发',
                    'start_time' => '2018-04',
                    'end_time' => '2020-04',
                    'desc' => '<ul><li>参与框架改造，负责中间件，验证器，日志组件编写 </li><li>负责用户中心，分享朋友圈，消息推送，社区，成长计划，活动拉新等等日常的迭代</li><li>scrapy爬取部分新闻网站信息流</li></ul>'
                ],
                [
                    'project_name' => 'webIm项目和菠萝英语',
                    'role' => '后端开发',
                    'start_time' => '2018-04',
                    'end_time' => '2020-04',
                    'desc' => '<ul><li>用swoft开发接线服务平台，把小程序中用户的http请求升级为websocket，然后在该后台统一分配，使客服可以在线解决学员咨询信息，或者系统自动回复学员</li><li>负责菠萝英语的英语二精讲，真题模拟，地图红包三个业务的敏捷开发管理，小程序周累计用户数10w+，曾登上小程序排行榜前十</li></ul>'
                ],
            ],
//            'internship_experience' => [    // 实习经历
//                [
//                    'company_name' => '',
//                    'position' => '',
//                    'start_time' => '',
//                    'end_time' => '',
//                    'desc' => '',
//                ]
//            ],
//            'campus_experience' => [    // 校园经历
//                [
//                    'campus_name' => '',
//                    'role' => '',
//                    'start_time' => '',
//                    'end_time' => '',
//                    'desc' => '',
//                ]
//            ],
            'skill_specialty' => [
                'desc' => '',
                'specialty' => [
                    [
                        'name' => 'PHP',
                        'proficiency' => '',
                        'desc' => '熟悉各类开源框架，组件的使用，有良好的代码开发习惯',
                    ],
                    [
                        'name' => 'Python，Golang',
                        'proficiency' => '',
                        'desc' => '编写过爬虫，微服务，QT，Rasa机器人等等',
                    ],
                    [
                        'name' => 'Mysql',
                        'proficiency' => '',
                        'desc' => '有丰富的数据库优化经验，负责公司RDS服务器的部署，运维，优化'
                    ],
                    [
                        'name' => 'Elasticsearch，MongoDB',
                        'proficiency' => '',
                        'desc' => '熟练掌握，有丰富的运维及优化经验',
                    ],
                    [
                        'name' => 'Redis，Rabbitmq，Canal',
                        'proficiency' => '',
                        'desc' => '对缓存的优化，一致性存储有丰富的经验',
                    ],
                    [
                        'name' => 'Linux，Shell',
                        'proficiency' => '',
                        'desc' => '负责公司阿里云服务器购买，部署，运维。日常mac开发',
                    ],
                    [
                        'name' => '敏捷开发，项目管理，系统架构',
                        'proficiency' => '',
                        'desc' => '有领导团队经验，负责系统技术选型，服务部署',
                    ],
                ]
            ],
            'certificates' => [
                'desc' => '<ul><li>英语四级</li><li>校三等奖学金</li></ul>',
                'certificate' => [
                    '英语四级'
                ]
            ],
            'self_evaluation' => '<p>动手能力强，善于用编程提高生产力，减少重复性工作。主动性高，善于找到优化的点并付诸行动。no bb，just do it<br/></p><p>ps：简历是自己程序生成的</p>',
            'hobbies' => [
                'desc' => '',
                'hobby' => [
                    '编程',
                    '做饭',
                    '开挂打游戏'
                ],
            ]
        ];
        return $this->success($data);
    }

    public function viewTpl(RequestInterface $request, RenderInterface $render)
    {
        $id = $request->query('id');
        $task = Task::findOrFail($id);
        $url = "template/{$task->source}/{$task->source_id}/index.tpl";
        $data = [
            'basic' => [
                'name' => '段伟',
                'sex' => '男',
                'birth_date' => '1990.12.26',
                'age' => '35',
                'avatar' => '/qmjl/1015/images/1.jpeg',
                'work_year' => '12年',
                'phone' => '13554672220',
                'email' => '673857675@qq.com',
                'marital_status' => '',
                'nation' => '汉',   // 民族
                'native_place' => '湖北',   //  籍贯
                'politics_status' => '团员',    // 政治面貌
            ],
            'job_intention' => [    // 求职意向
                'position' => 'php开发，golang开发',
                'place' => '武汉',
                'salary' => '面议',
                'entry_date' => '一个月内到岗',
            ],
            'educational_background' => [   // 教育经历
                [
                    'university_name' => '江汉大学',
                    'major' => '计算机科学与技术',
                    'start_time' => '2010-09',
                    'end_time' => '2014-07',
                    'degree' => '本科',
                    'desc' => '',
                    //'desc' => '<p><strong>主修课程：</strong>数据库。</p>',
                ],
            ],
            'work_experience' => [      // 工作经历
                [
                    'company_name' => '武汉浪云科技有限公司',
                    'position' => '印度信贷项目后端开发',
                    'start_time' => '2025-03',
                    'end_time' => '至今',
                    'desc' => '<ul>
                                <li>参与payrupik和pocketMitra信贷app的日常开发维护，payrupik的日均贷款订单数上万，印度贷款app排行前十，2025年贷款金额上亿</li>
                                <li>负责开发对接印度官方生活服务BBPS，上线两月交易额800w卢比，多次参与跨国会议，和印度技术人员沟通(英语文字交流，非口语)</li>
                                <li>参与公司LiteLLM的AI流量平台的接入和维护，推进工作AI流程化，提升开发效率百分之五十</li>
                                </ul>',
                ],
                [
                    'company_name' => '武汉鸣鸾科技有限公司',
                    'position' => '猎星项目部技术经理',
                    'start_time' => '2020-04',
                    'end_time' => '2025-03',
                    'desc' => '<ul>
                                <li>技术负责人，负责进度把控，任务分配</li>
                                <li>参与猎星招聘管理系统，简历解析服务，邮件扫描服务，日志服务等项目迭代，负责技术选型，模块设计，表结构设计，参与代码接口开发</li>
                                <li>负责项目运维，阿里云服务器管理，性能优化</li>
                                <li>基于NER标记法尝试过训练智能识别简历的大模型</li>
                                </ul>',
                ],
                [
                    'company_name' => '武汉尚德机构',
                    'position' => '后端开发',
                    'start_time' => '2018-04',
                    'end_time' => '2020-04',
                    'desc' => '<ul>
                                <li>尚德成长+微信小程序及菠萝英语小程序开发</li>
                                <li>webIm微信咨询请求收集分发平台开发</li>
                                <li>菠萝英语小程序开发，日活上万</li>
                                </ul>',
                ],
                [
                    'company_name' => '深圳充电网科技有限公司',
                    'position' => '后端开发',
                    'start_time' => '2015-05',
                    'end_time' => '2018-04',
                    'desc' => '<ul>
                                <li>充电网App开发，接入特斯拉、国网、南方电网等充电桩提供服务平台</li>
                                <li>充电网微信Saas平台开发，方便接入用户的私人电桩提供充电服务</li>
                               </ul>',
                ],
            ],
            'project_experience' => [   // 项目经历
                [
                    'project_name' => 'Payrupik版本迭代',
                    'role' => '后端开发',
                    'start_time' => '2025-03',
                    'end_time' => '至今',
                    'desc' => '<ul>
                                <li>独立接入印度支付方easebuzz的自动划扣功能，为app提供贷款到期自动扣款提升回款率，单日绑定划扣人数700+</li>
                                <li>独立负责印度生活缴费服务BBPS的接入，基于yii1，redis，rabbitmq等常规技术栈实现，上线两月后累计交易金额800w卢比，给app带来日活上千</li>
                                <li>参与payrupik运营后台需求开发和app版本迭代，率先使用Opencode、Trae、Claude code、Codex等AI工具开发并上线多个需求，提升开发效率百分之五十</li>
                                <li>基于google adk框架，开发了智能查找confluence Agent，智能连接开发服务器debug、总结接口调用链的Agent等等，大大提升了工作效率</li>
                                </ul>'
                ],
                [
                    'project_name' => 'LiteLLM平台搭建',
                    'role' => '后端开发',
                    'start_time' => '2025-03',
                    'end_time' => '至今',
                    'desc' => '<ul>
                                <li>搭建LiteLLM流量中转平台方便管理不同服务商的AI模型，给公司员工提供AI访问渠道</li>
                                <li>使用go编写cli图形化界面，方便一键注入API key和API URL到各种主流AI coding IDE中</li>
                                </ul>'
                ],
                [
                    'project_name' => '猎星招聘管理系统',
                    'role' => '项目负责人',
                    'start_time' => '2020-04',
                    'end_time' => '2025-03',
                    'desc' => '<ul>
                                <li>用elasticsearch作为搜索引擎，MySQL作为数据存储引擎,实现简历信息的复杂条件检索</li>
                                <li>利用阿里开源项目canal实现缓存同步一致性，根据mysql binlog日志的变动来更新缓存，将缓存业务与service分离，无需在代码中埋点更新缓存，只需要在异步任务中统一更新同步</li>
                                <li>rabbitmq实现异步消息队列，用到了延迟队列特性，利用web管理平台查看队列消费情况，随时调整消费者数量</li>
                                <li>采用prometheus和grafana部署监控，实时关注服务器运行状态，通过钉钉发送预警</li>
                                <li>为项目定制各种日志查看平台，包含接口请求日志，响应时间，debug追踪，用户操作日志，数据前后变化等等</li>
                                </ul>'
                ],
                [
                    'project_name' => '简历解析服务和邮件抓取服务',
                    'role' => '主程',
                    'start_time' => '2020-04',
                    'end_time' => '2025-03',
                    'desc' => '<ul>
                                <li>用yii2开发web服务接收用户简历，rabbitmq作为异步消息队列，使用Python脚本，nodejs服务，人脸识别服务等等作为转换工具，构建一套doc，docx，html，pdf，img等格式简历，转化为json数据的服务</li>
                                <li>用yii2开发web服务，读取企业用户的邮箱，筛选简历并入库到猎星招聘管理平台</></li>
                                </ul>'
                ],
                [
                    'project_name' => '尚德成长+',
                    'role' => '后端开发',
                    'start_time' => '2018-04',
                    'end_time' => '2020-04',
                    'desc' => '<ul>
                                <li>参与框架改造，负责中间件，验证器，日志组件编写 </li>
                                <li>负责用户中心，分享朋友圈，消息推送，社区，成长计划，活动拉新等等日常的迭代</li>
                                <li>scrapy爬取部分新闻网站信息流</li>
                                </ul>'
                ],
                [
                    'project_name' => 'webIm项目和菠萝英语',
                    'role' => '后端开发',
                    'start_time' => '2018-04',
                    'end_time' => '2020-04',
                    'desc' => '<ul>
                                <li>用swoft开发接线服务平台，把小程序中用户的http请求升级为websocket，然后在该后台统一分配，使客服可以在线解决学员咨询信息，或者系统自动回复学员</li>
                                <li>负责菠萝英语的英语二精讲，真题模拟，地图红包三个业务的敏捷开发管理，小程序周累计用户数10w+，曾登上小程序排行榜前十</li>
                               </ul>'
                ],
            ],
//            'internship_experience' => [    // 实习经历
//                [
//                    'company_name' => '',
//                    'position' => '',
//                    'start_time' => '',
//                    'end_time' => '',
//                    'desc' => '',
//                ]
//            ],
//            'campus_experience' => [    // 校园经历
//                [
//                    'campus_name' => '',
//                    'role' => '',
//                    'start_time' => '',
//                    'end_time' => '',
//                    'desc' => '',
//                ]
//            ],
            'skill_specialty' => [
                'desc' => '',
                'specialty' => [
                    [
                        'name' => 'PHP，Python，Golang',
                        'proficiency' => '',
                        'desc' => '熟悉Yii，Hyperf，Gin，go-micro等框架使用，熟悉微服务，grpc，分布式等等',
                    ],
                    [
                        'name' => 'AI coding',
                        'proficiency' => '',
                        'desc' => '熟悉多agent全自动完成需求理解以及开发自测全流程',
                    ],
                    [
                        'name' => 'Mysql，ES，MongoDB',
                        'proficiency' => '',
                        'desc' => '有丰富的数据库优化经验，不同数据库的业务使用场景优缺点，曾负责公司RDS服务器的部署，运维，优化'
                    ],
                    [
                        'name' => 'Redis，Rabbitmq，Canal',
                        'proficiency' => '',
                        'desc' => '对缓存的优化，一致性存储有丰富的经验',
                    ]
                ]
            ],
            'certificates' => [
                'desc' => '<ul><li>英语四级</li><li>校三等奖学金</li></ul>',
                'certificate' => [
                    '英语四级'
                ]
            ],
            'self_evaluation' => '',
            'hobbies' => [
                'desc' => '',
                'hobby' => [],
            ]
        ];

        return $render->render($url, $data);
    }
}
