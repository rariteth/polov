<?php

namespace argilla\modules\project\controllers;

use argilla\modules\project\components\ProjectService;
use argilla\modules\project\models\Project;
use CDbCriteria;
use Product;
use ProductSection;

class ProjectController extends \FController
{
  public $pageSize = 12;

  public function actionIndex()
  {
    $projectService = new ProjectService();

    $this->breadcrumbs = [
      'Проекты'
    ];

    $data = [
      'sections' => $projectService->getSections(),
      'projectsDataProvider' => $projectService->getProjectsDataProvider(),
      'allCount' => $projectService->getProjectsCountItems()
    ];

    $this->renderFirst(['projects_list', 'default-front/projects_list'], $data);
  }

  public function actionSection($sectionUrl)
  {
    /** @var ProductSection $section */
    $section = ProductSection::model()->findByUrl($sectionUrl);
    $projectService = new ProjectService();

    $this->breadcrumbs = [
      'Проекты' => $this->createUrl('project/index'),
      $section->name
    ];


    $data = [
      'sections' => $projectService->getSections(),
      'currentSection' => $section,
      'projectsDataProvider' => $projectService->getProjectsDataProvider($section->id),
      'allCount' => $projectService->getProjectsCountItems()
    ];

    $this->renderFirst(['projects_list', 'default-front/projects_list'], $data);
  }

  public function actionOne($url)
  {
    /** @var Project $project */
    $project = Project::model()->visible()->findByUrl($url);

    $this->breadcrumbs = [
      'Проекты' => $this->createUrl('project/index')
    ];

    $relatedProductsDataProvider = $project->getAssociationForMe(Product::class)->getList()->getDataProvider();
    $projectService = new ProjectService();
    $data = [
      'project' => $project,
      'relatedProductsDataProvider' => $relatedProductsDataProvider,
      'relatedProjectsDataProvider' => new \FArrayDataProvider($projectService->getRelatedProjects($project), ['pagination' => false])
    ];

    $this->renderFirst(['project'], $data);
  }
}