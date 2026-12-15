<?php

class AccountReceivableController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'report') {
            if (!(Yii::app()->user->checkAccess('deliveryReport'))) {
                $this->redirect(array('/site/login'));
            }
        }

        $filterChain->run();
    }

    public function actionSummary() {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $saleInvoice = Search::bind(new SaleInvoice('search'), isset($_GET['SaleInvoice']) ? $_GET['SaleInvoice'] : array());
        $branch = isset($_GET['branch']) ? $_GET['branch'] : '';
        $listData = CHtml::listData(Branch::model()->findAll(), 'id', 'name');

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : date('Y-m-d');
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : date('Y-m-d');
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $customerName = (isset($_GET['CustomerName'])) ? $_GET['CustomerName'] : '';

        $agingPayableSummary = new AgingScheduleSummary($saleInvoice->search());
        $agingPayableSummary->setupLoading();
        $agingPayableSummary->setupPaging($pageSize, $currentPage);
        $agingPayableSummary->setupSorting();
        $agingPayableSummary->setupFilter($startDate, $endDate, $customerName);
        $agingPayableSummary->setupBranch($branch);

        $this->render('summary', array(
            'saleInvoice' => $saleInvoice,
            'agingPayableSummary' => $agingPayableSummary,
            'branch' => $branch,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'customerName' => $customerName,
            'currentSort' => $currentSort,
            'listData' => $listData
        ));
    }

    public function reportTotalPayable($dataProvider) {
        $grandTotal = 0.00;

        foreach ($dataProvider->data as $data) {
            $grandTotal += $data->totalInvoice;
        }

        return $grandTotal;
    }

    public function actionAjaxHtmlCustomer() {         //find customer based on selected branch
        if (Yii::app()->request->isAjaxRequest) {
            $customer = Customer::model()->findAllByAttributes(array(
                'branch_id' => $_POST['BranchId']
            ), array(
                'order' => 'name ASC'
            ));

            $saleInvoice = Search::bind(new SaleInvoice('search'), isset($_GET['SaleInvoice']) ? $_GET['SaleInvoice'] : array());

            $this->renderPartial('_customer', array(
                'customer' => $customer,
                'saleInvoice' => $saleInvoice
            ));
        }
    }
}