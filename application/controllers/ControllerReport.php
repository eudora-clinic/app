<?php
defined('BASEPATH') or exit('No direct script access allowed');
class ControllerReport extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
        header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
        header("If-Modified-Since: Mon, 22 Jan 2008 00:00:00 GMT");
        header("Cache-Control: no-store, no-cache, must-revalidate");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Cache-Control: private");
        header("Pragma: no-cache");
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
        header('Access-Control-Max-Age: 1000');
        header('Access-Control-Allow-Headers: Content-Type');
        $this->load->model('ModelReport');
        $this->load->library('Utility');
        $this->load->library('Datatables');
        date_default_timezone_set('Asia/Jakarta');
    }

    function content($type = "", $param1 = "", $param2 = "")
    {
        error_reporting(0);
        ini_set('display_errors', 0);
        if (!$this->session->userdata('is_login')) {
            $this->load->view('login');
        } else {
            switch ($type) {
                case 'reportRevenueByCustomer':
                    $data['title'] = 'reportRevenueByCustomer';
                    $data['content'] = 'Report/reportRevenueByCustomer';
                    $data['mod'] = $type;
                    break;
                case 'reportStockOpname':
                    $data['title'] = 'reportStockOpname';
                    $data['content'] = 'Report/reportStockOpname';
                    $data['mod'] = $type;
                    break;
                case 'stockOpnameDetail':
                    $id = $this->input->get('stock_opname_id', TRUE);
                    $data = $this->ModelReport->getDetailStockOpname($id);
                    $data = [
                        'title' => 'STOCK OPNAME DETAIL',
                        'content' => 'Report/stockOpnameDetail',
                        'data' => $data
                    ];
                    $data['mod'] = $type;
                    break;
                case 'reportTransactionsByProduct':
                    $data = [
                        'title' => 'STOCK OPNAME DETAIL',
                        'content' => 'Report/reportTransactionsByProduct',
                    ];
                    $data['mod'] = $type;
                    break;
                case 'reportCustomerDoingAndSpending':
                    $data = [
                        'title' => 'STOCK OPNAME DETAIL',
                        'content' => 'Report/reportCustomerDoingAndSpending',
                    ];
                    $data['mod'] = $type;
                    break;
            }
            $db_oriskin = $this->load->database('oriskin', true);
            $userid = $this->session->userdata('userid');
            $locationid = $this->session->userdata('locationid');
            $query = $db_oriskin->query('SELECT locationaccsesid FROM msuser WHERE id = ' . $userid . '')->row_array();
            $locationAccsesIds = isset($query['locationaccsesid']) ? preg_replace('/[^0-9,]/', '', $query['locationaccsesid']) : '';
            $locationList = $db_oriskin->query("SELECT DISTINCT id, name FROM mslocation")->result_array();
            $data['locationList'] = $locationList;
            $data['locationId'] = $locationid;
            $data['userId'] = $userid;
            $this->load->view('index', $data);
        }
    }

    function handleReportRevenueByCustomer()
    {
        $period = $this->input->post('periodSearch') ?: date('Y-m');

        $reportDataCustomerExpend = $this->ModelReport->getReportRevenueByCustomer($period, 1);
        $reportDataSummary = $this->ModelReport->getReportRevenueByCustomer($period, 2);
        $reportDataNewMember = $this->ModelReport->getReportRevenueByCustomer($period, 3);

        if ($this->input->is_ajax_request()) {
            echo json_encode([
                'status' => 200,
                'dataCustomerSpend' => $reportDataCustomerExpend,
                'dataSummary' => $reportDataSummary,
                'dataNewMember' => $reportDataNewMember
            ]);
            exit;
        }
    }

    function getStockOpnameList()
    {
        $dateStart = $this->input->post('dateStart') ?: date('Y-m-d');
        $dateEnd = $this->input->post('dateEnd') ?: date('Y-m-d');


        $reportData = $this->ModelReport->getStockOpnameList($dateStart, $dateEnd);

        if ($this->input->is_ajax_request()) {
            echo json_encode([
                'status' => 200,
                'data' => $reportData
            ]);
            exit;
        }
    }

    function getDetailStockOpnameAdjustment()
    {
        $locationid = $this->input->post('locationid');
        $date = $this->input->post('date');

        // echo json_encode([
        //     'status' => 200,
        //     'data' => $locationid,
        //     'date' => $date
        // ]);

        $reportData = $this->ModelReport->getDetailStockOpnameAdjustment($locationid, $date);

        if ($this->input->is_ajax_request()) {
            echo json_encode([
                'status' => 200,
                'data' => $reportData
            ]);
            exit;
        }
    }

    public function createStockOpname()
    {
        error_reporting(0);
        ini_set('display_errors', 0);
        $db_oriskin = $this->load->database('oriskin', true);

        $id = $this->input->post('id');
        $stockopnamedate = $this->input->post('stockopnamedate');
        $locationid = $this->input->post('locationid');
        $isactive = $this->input->post('isactive');
        $remarks = $this->input->post('remarks');

        if (!$stockopnamedate || !$locationid) {
            echo json_encode([
                'success' => false,
                'message' => 'data tidak valid',
            ]);
        }

        $db_oriskin->select('id');
        $db_oriskin->from('stock_opname');
        $db_oriskin->where('locationid', $locationid);
        $db_oriskin->where('stockopnamedate', $stockopnamedate);
        $hasId = $db_oriskin->get()->row('id');

        if ($hasId && $hasId != $id) {
            echo json_encode([
                'success' => false,
                'message' => 'Data stock opname sudah ada',
            ]);
            return;
        }

        $updateData = [
            'stockopnamedate' => $stockopnamedate,
            'locationid' => $locationid,
            'remarks' => $remarks,
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $this->session->userdata('userid'),
            'isactive' => $isactive
        ];


        if ($id) {
            $result = $this->ModelReport->updateStockOpname($updateData, $id);
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'User berhasil diupdate',
                    'data' => $updateData
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'User gagal diupdate',
                    'data' => $updateData
                ]);
            }
        } else {
            $result = $this->ModelReport->createStockOpname($updateData);

            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'User berhasil dibuat',
                    'data' => $updateData
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'User gagal dibuat',
                    'data' => $updateData
                ]);
            }
        }
    }

    // public function getDetailStockOpname($id)
    // {
    //     $this->output->set_content_type('application/json');

    //     $data = $this->ModelReport->getDetailStockOpname($id);

    //     if ($data) {
    //         $this->output->set_output(json_encode([
    //             'success' => true,
    //             'data' => $data
    //         ]));
    //     } else {
    //         $this->output->set_output(json_encode([
    //             'success' => false,
    //             'message' => 'Data not found'
    //         ]));
    //     }
    // }

    public function getDetailStockOpname($id)
    {
        $this->output->set_content_type('application/json');

        $data = $this->ModelReport->getDetailStockOpname($id);

        if ($data) {
            // Ambil exp_date & quantity dari tabel stock_opname_expdate
            $db_oriskin = $this->load->database('oriskin', true);
            $db_oriskin->select('id, exp_date, quantity');
            $db_oriskin->from('stock_opname_expdate');
            $db_oriskin->where('stockopnamedetail_id', $id);
            $expData = $db_oriskin->get()->result_array();

            $this->output->set_output(json_encode([
                'success' => true,
                'data' => $data,
                'expdates' => $expData
            ]));
        } else {
            $this->output->set_output(json_encode([
                'success' => false,
                'message' => 'Data not found'
            ]));
        }
    }

    public function deleteStockOpnameExpDate($id)
	{
		header('Content-Type: application/json');

		$db_oriskin = $this->load->database('oriskin', true);

		if (!$id) {
			echo json_encode(['success' => false, 'message' => 'ID tidak ditemukan']);
			return;
		}

		// pastikan data ada dulu
		$data = $db_oriskin->get_where('stock_opname_expdate', ['id' => $id])->row_array();
		if (!$data) {
			echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan']);
			return;
		}

		// hapus data
		$db_oriskin->where('id', $id);
		$deleted = $db_oriskin->delete('stock_opname_expdate');

		if ($deleted) {
			echo json_encode(['success' => true, 'message' => 'Data exp date berhasil dihapus']);
		} else {
			echo json_encode(['success' => false, 'message' => 'Gagal menghapus data exp date']);
		}
	}

    public function getStockOpnameDetail($ingredientid, $stock_opname_id)
    {
        $this->output->set_content_type('application/json');
        $db_oriskin = $this->load->database('oriskin', true);

        // Ambil satu baris detail sesuai locationid, ingredientid, dan stock_opname_id
        $detail = $db_oriskin->select('*')
            ->from('stock_opname_detail')
            ->where('stock_opname_id', $stock_opname_id)
            ->where('ingredientid', $ingredientid)
            ->get()
            ->row_array();

        if ($detail) {
            // Ambil exp_date & quantity berdasarkan id detail yang ditemukan
            $db_oriskin->select('stockopnamedetail_id, exp_date, quantity,id');
            $db_oriskin->from('stock_opname_expdate');
            $db_oriskin->where('stockopnamedetail_id', $detail['id']);
            $expData = $db_oriskin->get()->result_array();

            $this->output->set_output(json_encode([
                'success' => true,
                'details' => $detail,
                'expdates' => $expData
            ]));
        } else {
            $this->output->set_output(json_encode([
                'success' => false,
                'message' => 'Data not found'
            ]));
        }
    }



    // public function createStockOpnameAdjustment()
    // {
    //     error_reporting(0);
    //     ini_set('display_errors', 0);
    //     $db_oriskin = $this->load->database('oriskin', true);

    //     $ingredientid = $this->input->post('ingredientid');
    //     $stock_opname_id = $this->input->post('stock_opname_id');
    //     $last_stock = $this->input->post('last_stock');
    //     $stock = $this->input->post('stock');
    //     $note = $this->input->post('note');
    //     $exp_date = $this->input->post('exp_date') ?? null;

    //     if (!$ingredientid || !$stock_opname_id) {
    //         echo json_encode([
    //             'success' => false,
    //             'message' => 'data tidak valid',
    //         ]);
    //     }

    //     $db_oriskin->select('id');
    //     $db_oriskin->from('stock_opname_detail');
    //     $db_oriskin->where('ingredientid', $ingredientid);
    //     $db_oriskin->where('stock_opname_id', $stock_opname_id);
    //     $hasId = $db_oriskin->get()->row('id');



    //     $updateData = [
    //         'stock_opname_id' => $stock_opname_id,
    //         'last_stock' => $last_stock,
    //         'stock' => $stock,
    //         'note' => $note,
    //         'created_at' => date('Y-m-d H:i:s'),
    //         'created_by' => $this->session->userdata('userid'),
    //         'ingredientid' => $ingredientid,
    //         'exp_date' => $exp_date,
    //     ];

    //     if ($hasId) {
    //         $result = $this->ModelReport->updateStockOpnameAdjustment($updateData, $hasId);
    //         if ($result) {
    //             echo json_encode([
    //                 'success' => true,
    //                 'message' => 'User berhasil diupdate',
    //                 'data' => $updateData
    //             ]);
    //         } else {
    //             echo json_encode([
    //                 'success' => false,
    //                 'message' => 'User gagal diupdate',
    //                 'data' => $updateData
    //             ]);
    //         }
    //     } else {
    //         $result = $this->ModelReport->createStockOpnameAdjustment($updateData);

    //         if ($result) {
    //             echo json_encode([
    //                 'success' => true,
    //                 'message' => 'User berhasil dibuat',
    //                 'data' => $updateData
    //             ]);
    //         } else {
    //             echo json_encode([
    //                 'success' => false,
    //                 'message' => 'User gagal dibuat',
    //                 'data' => $updateData
    //             ]);
    //         }
    //     }
    // }

    public function createStockOpnameAdjustment()
    {
        error_reporting(0);
        ini_set('display_errors', 0);
        $db_oriskin = $this->load->database('oriskin', true);

        $ingredientid = $this->input->post('ingredientid');
        $last_stock = $this->input->post('last_stock');
        $stock = $this->input->post('stock');
        $note = $this->input->post('note');
        $exp_dates = $this->input->post('exp_dates');   
        $quantities = $this->input->post('quantities');
        $stock_opname_id = $this->input->post('stock_opname_id');

        if (!$ingredientid && $stock_opname_id) {
            echo json_encode([
                'success' => false,
                'message' => 'Data tidak valid',
            ]);
            return;
        }

        $db_oriskin->select('id');
        $db_oriskin->from('stock_opname_detail');
        $db_oriskin->where('ingredientid', $ingredientid);
        $db_oriskin->where('stock_opname_id', $stock_opname_id);
        $hasId = $db_oriskin->get()->row('id');

        $updateData = [
            'stock_opname_id' => $stock_opname_id,
            'last_stock' => $last_stock,
            'stock' => $stock,
            'note' => $note,
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $this->session->userdata('userid'),
            'ingredientid' => $ingredientid,
        ];

        if ($hasId) {
            $result = $this->ModelReport->updateStockOpnameAdjustment($updateData, $hasId);
            $detailId = $hasId;
        } else {
            $result = $this->ModelReport->createStockOpnameAdjustment($updateData);
            $detailId = $db_oriskin->insert_id();
        }

        if ($result && $detailId) {
            if (!empty($exp_dates) && is_array($exp_dates)) {
                foreach ($exp_dates as $i => $exp) {
                    $expInsert = [
                        'stockopnamedetail_id' => $detailId,
                        'exp_date' => !empty($exp) ? $exp : null,
                        'quantity' => $quantities[$i] ?? 0,
                        'createdat' => date('Y-m-d H:i:s'),
                        'createdby' => $this->session->userdata('userid'),
                    ];
                    $db_oriskin->insert('stock_opname_expdate', $expInsert);
                }
            }
            echo json_encode([
                'success' => true,
                'message' => 'Stock Opname berhasil disimpan',
                'data' => $updateData,
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan Stock Opname',
            ]);
        }
    }


    public function saveStockOpnameBulk()
    {
        // $items = $this->input->post('items'); // array dari JS
        $db_oriskin = $this->load->database('oriskin', true);

        $json = $this->input->raw_input_stream;
        $post = json_decode($json, true);

        $items = $post['items'] ?? [];

        if (!$items) {
            echo json_encode(['success' => false, 'message' => 'No data received']);
            return;
        }

        $results = [];
        $successCount = 0;
        $failCount = 0;
        $hasData = 0;
        $dataProcess = 0;

        foreach ($items as $item) {
            $dataProcess++;
            try {
                $ingredientid = $item['ingredientid'];
                $stockOpnameId = $item['stock_opname_id'];

                $exists = $db_oriskin->where('stock_opname_id', $stockOpnameId)
                    ->where('ingredientid', $ingredientid)
                    ->get('adjustment_stock')
                    ->row();

                $data = [
                    'stock_opname_id' => $stockOpnameId,
                    'ingredientid' => $ingredientid,
                    'qty' => abs($item['difference']),
                    'note' => $item['note'],
                    'type' => $item['type'],
                    'updated_at' => date('Y-m-d H:i:s'),
                    'updated_by' => $this->session->userdata('userid')
                ];

                if ($exists) {
                    $ok = $db_oriskin->where('id', $exists->id)->update('adjustment_stock', $data);
                    if ($ok) {
                        $successCount++;
                        $hasData++;
                        $results[] = ['ingredientid' => $ingredientid, 'status' => 'updated'];
                    } else {
                        $failCount++;
                        $results[] = ['ingredientid' => $ingredientid, 'status' => 'failed update'];
                    }
                } else {
                    $data['created_at'] = date('Y-m-d H:i:s');
                    $data['created_by'] = $this->session->userdata('userid');
                    $ok = $db_oriskin->insert('adjustment_stock', $data);
                    if ($ok) {
                        $successCount++;
                        $results[] = ['ingredientid' => $ingredientid, 'status' => 'inserted'];
                    } else {
                        $failCount++;
                        $results[] = ['ingredientid' => $ingredientid, 'status' => 'failed insert'];
                    }
                }
            } catch (Exception $e) {
                $failCount++;
                $results[] = [
                    'ingredientid' => $item['ingredientid'] ?? null,
                    'status' => 'error',
                    'message' => $e->getMessage()
                ];
            }
        }

        echo json_encode([
            'success' => ($failCount == 0),
            'success_count' => $successCount,
            'hasData' => $hasData,
            'dataProcess' => $dataProcess,
            'fail_count' => $failCount,
            'details' => $results,
            'items' => $items
        ]);
    }

    public function getProductsByType($typeId)
    {
        $db_oriskin = $this->load->database('oriskin', true);

        if ($typeId == 1) {
            $products = $db_oriskin
                ->select('id, name')
                ->from('mstreatment')
                ->get()
                ->result_array();
        } elseif ($typeId == 2) {
            $products = $db_oriskin
                ->select('id, name')
                ->from('msproductmembershiphdr')
                ->get()
                ->result_array();
        } elseif ($typeId == 3) {
            $products = $db_oriskin
                ->select('id, name')
                ->from('msproduct')
                ->get()
                ->result_array();
        }
        echo json_encode($products);
    }

    function getReportTransactionByProduct()
    {
        $dateStart = $this->input->post('dateStart') ?: date('Y-m-d');
        $dateEnd = $this->input->post('dateEnd') ?: date('Y-m-d');
        $locationid = $this->input->post('locationid');
        $productid = $this->input->post('productid');
        $producttypeid = $this->input->post('producttypeid');

        $reportData = $this->ModelReport->getReportTransactionByProduct($dateStart, $dateEnd, $locationid, $productid, $producttypeid);

        if ($this->input->is_ajax_request()) {
            echo json_encode([
                'status' => 200,
                'data' => $reportData
            ]);
            exit;
        }
    }

    function getReportCustomerDoingAndSpending()
	{
		$dateStart = $this->input->post('dateStart') ?: date('Y-m-d');
		$dateEnd = $this->input->post('dateEnd') ?: date('Y-m-d');

		$reportData = $this->ModelReport->getReportCustomerDoingAndSpending($dateStart, $dateEnd);
        $reportDataDetail = $this->ModelReport->getReportCustomerDoingAndSpendingDetail($dateStart, $dateEnd);




		if ($this->input->is_ajax_request()) {
			echo json_encode([
				'status' => 200,
				'data' => $reportData,
                'data_detail' => $reportDataDetail
			]);
			exit;
		}

		return [
			'reportCustomerDoingAndSpending' => $reportData,
			'dateStart' => $dateStart,
			'dateEnd' => $dateEnd
		];
	}


}


