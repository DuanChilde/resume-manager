<?php

declare(strict_types=1);

namespace App\Command;

use App\Service\TaskService;
use Hyperf\Command\Command as HyperfCommand;
use Hyperf\Command\Annotation\Command;
use Psr\Container\ContainerInterface;
use Symfony\Component\Console\Input\InputArgument;
use voku\helper\HtmlDomParser;
use voku\helper\SimpleHtmlDom;
use function App\copy_dir;

/**
 * @Command
 */
class TemplateImportCommand extends HyperfCommand
{
    /**
     * @var ContainerInterface
     */
    protected $container;

    public function __construct(ContainerInterface $container)
    {
        $this->container = $container;

        parent::__construct('template:import');
    }

    public function configure()
    {
        parent::configure();
        $this->setDescription('import template');
    }

    public function handle()
    {
        $from = $this->input->getArgument('from') ?? '';
        $id = $this->input->getArgument('id') ?? '';

        $templateDir = '/Users/duanwei/Workspace/crawl_template/crawl_template/download';
        switch ($from) {
            case 'qmjl':
                // 拷贝静态资源
                $dest = BASE_PATH . '/public/qmjl/'.$id.'/';
                if(!is_dir($dest)) {
                    mkdir($dest,0777,true);
                    copy_dir($templateDir.'/qmjl/'.$id,$dest);
                }
                $content = file_get_contents($dest.'index.html');
                // 替换静态资源路径
                $content = str_replace('./','/qmjl/'.$id.'/',$content);
                // 将html转换成smarty 模板
                $content = $this->qmjlChangeToTpl($content);
                $tplDir = BASE_PATH.'/storage/view/template/qmjl/'.$id.'/';

                if(!is_dir($tplDir)) {
                    mkdir($tplDir,0777,true);
                    file_put_contents($tplDir.'index.tpl',$content);
                } else {
                    $this->line("目标资源已存在", 'error');
                }
                break;
            default:
                $this->line("不支持来源", 'error');
        }
        // 插入任务
        $taskService = new TaskService();
        $taskService->add($from,$id);
    }

    protected function getArguments()
    {
        return [
            ['from', InputArgument::REQUIRED, '平台来源'],
            ['id', InputArgument::OPTIONAL, '模板id']
        ];
    }

    private function qmjlChangeToTpl($content)
    {
        // 替换
        $dom = new HtmlDomParser($content);
        // 基本信息
        $basicInfo = $dom->findOne('div[id=basicInfo]');
        // 替换年龄
        $basicInfo->innerhtml = preg_replace('/[1-9][0-9]岁/','{$basic["age"]}岁',$basicInfo->innerhtml);
        // 替换性别
        $basicInfo->innerhtml = preg_replace('/[男|女]+/u','{$basic["sex"]}',$basicInfo->innerhtml,1);
        // 籍贯
        $basicInfo->innerhtml = preg_replace('/[上海|武汉]+/u','{$basic["native_place"]}',$basicInfo->innerhtml,1);
        // 工作经验
        $basicInfo->innerhtml = preg_replace('/[0-9]{0,2}年经验/u','{$basic["work_year"]}',$basicInfo->innerhtml,1);
        // 手机号
        $basicInfo->innerhtml = preg_replace('/(13[0-9]|14[5|7]|15[0|1|2|3|5|6|7|8|9]|18[0|1|2|3|5|6|7|8|9])\d{8}/','{$basic["phone"]}',$basicInfo->innerhtml,1);
        // 邮箱
        $basicInfo->innerhtml = preg_replace('/\w+([-+.]\w+)*@\w+([-.]\w+)*\.\w+([-.]\w+)*/','{$basic["email"]}',$basicInfo->innerhtml,1);
        // photo_box
        $dom->findOne('div[class=photo_box]')->findOne('img')->setAttribute('src','{$basic["avatar"]');
        // myname
        $nameEle = $dom->findOne('div[id=myname]');
        $nameEle->innerhtml = strstr($nameEle->innerhtml,'简历') ? '{$basic["name"]}简历' : '{$basic["name"]}';
        // 意向
        $expectEle = $dom->findOne('ul[class=yixiang_tip]');
        $expectEle->innerhtml = str_replace('行政专员','{$job_intention["position"]}',$expectEle->innerhtml);
        $expectEle->innerhtml = str_replace('上海','{$job_intention["place"]}',$expectEle->innerhtml);
        $expectEle->innerhtml = str_replace('15000/月','{$job_intention["salary"]}',$expectEle->innerhtml);
        $expectEle->innerhtml = str_replace('一个月内到岗','{$job_intention["entry_date"]}',$expectEle->innerhtml);

        $dom->save();
        return $dom->html();
    }
}
