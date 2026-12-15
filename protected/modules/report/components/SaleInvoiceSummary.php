<?php

class SaleInvoiceSummary extends CComponent {

    public $dataProvider;

    public function __construct($dataProvider) {
        $this->dataProvider = $dataProvider;
    }

    public function setupLoading() {
        $this->dataProvider->criteria->with = array(
            'branch:resetScope',
            'deliveryHeader' => array(
                'with' => array(
                    'saleHeader' => array(
                        'with' => array('customer:resetScope'),
                    ),
                ),
            ),
        );

        $this->dataProvider->sort->defaultOrder = 't.date, t.cn_ordinal';
    }

    public function setupPaging($pageSize, $currentPage) {
        $pageSize = (empty($pageSize)) ? 10 : $pageSize;
        $pageSize = ($pageSize <= 0) ? 1 : $pageSize;
        $this->dataProvider->pagination->pageSize = $pageSize;

        $currentPage = (empty($currentPage)) ? 0 : $currentPage - 1;
        $this->dataProvider->pagination->currentPage = $currentPage;
    }

    public function setupSorting() {
        $this->dataProvider->sort->attributes = array('t.date', 'customer.company');
        $this->dataProvider->criteria->order = $this->dataProvider->sort->orderBy;
    }

    public function setupFilter(array $filters) {

        $this->dataProvider->criteria->addBetweenCondition('t.date', $filters['startDate'], $filters['endDate']);
//        $this->dataProvider->criteria->compare('saleHeader.customer_id', $filters['customerId']);
        $this->dataProvider->criteria->compare('customer.company', $filters['customerName'], true);
        $this->dataProvider->criteria->compare('t.branch_id', $filters['branchId']);
    }
}