<?php

namespace App\Imports;

use App\Models\CompanyPayment;
use App\Models\CurrencyExchange;
use DateTime;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\Ejogga;
use App\Models\Module;
use App\Models\Import;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Delivery;
use App\Models\Feedback;
use App\Models\StockLog;
use App\Models\OrderItem;
use App\Models\Warehouse;
use App\Models\InvoiceItem;
use Illuminate\Support\Str;
use App\Models\ProductStock;
use App\Models\DeliveryItem;
use App\Models\ProductTitle;
use App\Models\SalesChannel;
use App\Models\WarehouseStock;
use App\Services\Traits\Logger;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use App\Services\Traits\DefaultActiveLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class EjoggaImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    protected $fileName;
    use Logger;
    use DefaultActiveLog;

    public function __construct($file)
    {
        $this->fileName = $file;

    }

    /**
     * @param Collection $collection
     */
    public function collection(Collection $rows)
    {
        $channel_id = request()->get('channel_id');
        $saleChannel = SalesChannel::where('id', $channel_id)->first();
        $import = Import::updateOrCreate(['file_name' => $this->fileName], [
            'channel_id' => $saleChannel->id,
            'file_name' => $this->fileName,
            'user_id' => Auth::user()->id,
            'company_id' => Auth::user() ? Auth::user()->company_id : '',
        ]);


        foreach ($rows as $row) {

            $date1 = strtr($row['order_date'], '/', '-');
            $date2 = substr($date1, 0, -6);

            if (DateTime::createFromFormat('Y-m-d', $date2) !== FALSE) {
                $date3 = Carbon::createFromFormat('Y-m-d', $date2);
                $date4 = $date3->toDateString();
               }  else {
                   $date4 =  date('Y-m-d', strtotime($date2));
               };

            $date = $row['order_date'] == null ? null : date('Y-m-d', strtotime($date1));
            $customer_first_name = $row['first_name_billing'] == null ? null : Str::of($row['first_name_billing'])->trim();
            $customer_last_name = $row['last_name_billing'] == null ? null : Str::of($row['last_name_billing'])->trim();
            $cudtomer_name = $customer_first_name . " " . $customer_last_name;
            $customer_shipping_first_name = $row['first_name_shipping'] == null ? null : Str::of($row['first_name_shipping'])->trim();
            $customer_shipping_last_name = $row['last_name_shipping'] == null ? null : Str::of($row['last_name_shipping'])->trim();
            $shipping_customer_name = $customer_shipping_first_name . " " . $customer_shipping_last_name;
            $productTitle = ProductTitle::where('product_title', $row['item_name'])->first();

            $str = substr($this->fileName, 19);
            if (!$productTitle) {
                $error = ValidationException::withMessages([
                    'name' => ['Please add' . ' "' . $row['item_name'] . '" ' . ' into Product title table because this product name is not matching any lable. The file name is ' . $str . ' and order number is ' . $row['order_number']]
                ]);
                throw $error;
            }

            $moduleName = Ejogga::updateOrCreate(
                ['order_number' => $row['order_number']],
                [
                    'product_id' => $productTitle ? $productTitle->product_id : null,
                    'order_number' => $row['order_number'] == null ? null : Str::of($row['order_number'])->trim(),
                    'import_id' => $import->id,
                    'company_id' => Auth::user() ? Auth::user()->company_id : '',
                    'order_status' => $row['order_status'] == null ? null : Str::of($row['order_status'])->trim(),
                    'order_date' => $date4,
                    'customer_note' => $row['customer_note'] == null ? null : Str::of($row['customer_note'])->trim(),
                    'billing_first_name' => $row['first_name_billing'] == null ? null : Str::of($row['first_name_billing'])->trim(),
                    'billing_last_name' => $row['last_name_billing'] == null ? null : Str::of($row['last_name_billing'])->trim(),
                    'billing_company' => $row['company_billing'] == null ? null : Str::of($row['company_billing'])->trim(),
                    'billing_address_1_2' => $row['address_12_billing'] == null ? null : Str::of($row['address_12_billing'])->trim(),
                    'billing_city' => $row['city_billing'] == null ? null : Str::of($row['city_billing'])->trim(),
                    'billing_postcode' => $row['postcode_billing'] == null ? null : Str::of($row['postcode_billing'])->trim(),
                    'billing_country_code' => $row['country_code_billing'] == null ? null : Str::of($row['country_code_billing'])->trim(),
                    'billing_email' => $row['email_billing'] == null ? null : Str::of($row['email_billing'])->trim(),
                    'billing_phone' => $row['phone_billing'] == null ? null : Str::of($row['phone_billing'])->trim(),
                    'shipping_first_name' => $row['first_name_shipping'] == null ? null : Str::of($row['first_name_shipping'])->trim(),
                    'shipping_last_name' => $row['last_name_shipping'] == null ? null : Str::of($row['last_name_shipping'])->trim(),
                    'shipping_address_1_2' => $row['address_12_shipping'] == null ? null : Str::of($row['address_12_shipping'])->trim(),
                    'shipping_city' => $row['city_shipping'] == null ? null : Str::of($row['city_shipping'])->trim(),
                    'shipping_state_code' => $row['state_code_shipping'] == null ? null : Str::of($row['state_code_shipping'])->trim(),
                    'shipping_postcode' => $row['postcode_shipping'] == null ? null : Str::of($row['postcode_shipping'])->trim(),
                    'shipping_country_code' => $row['country_code_shipping'] == null ? null : Str::of($row['country_code_shipping'])->trim(),
                    'payment_method_title' => $row['payment_method_title'] == null ? null : Str::of($row['payment_method_title'])->trim(),
                    'cart_discount_amount' => $row['cart_discount_amount'] == null ? null : Str::of($row['cart_discount_amount'])->trim(),
                    'order_subtotal_amount' => $row['order_subtotal_amount'] == null ? null : Str::of($row['order_subtotal_amount'])->trim(),
                    'shipping_method_title' => $row['shipping_method_title'] == null ? null : Str::of($row['shipping_method_title'])->trim(),
                    'order_shipping_amount' => $row['order_shipping_amount'] == null ? null : Str::of($row['order_shipping_amount'])->trim(),
                    'order_refund_amount' => $row['order_refund_amount'] == null ? null : Str::of($row['order_refund_amount'])->trim(),
                    'order_total_amount' => $row['order_total_amount'] == null ? null : Str::of($row['order_total_amount'])->trim(),
                    'order_total_tax_amount' => $row['order_total_tax_amount'] == null ? null : Str::of($row['order_total_tax_amount'])->trim(),
                    'sku' => $row['sku'] == null ? null : Str::of($row['sku'])->trim(),
                    'item' => $row['item'] == null ? null : Str::of($row['item'])->trim(),
                    'item_name' => $row['item_name'] == null ? null : Str::of($row['item_name'])->trim(),
                    'quantity' => $row['quantity'] == null ? null : Str::of($row['quantity'])->trim(),
                    'item_cost' => $row['item_cost'] == null ? null : Str::of($row['item_cost'])->trim(),
                    'coupon_code' => $row['coupon_code'] == null ? null : Str::of($row['coupon_code'])->trim(),
                    'discount_amount' => $row['discount_amount'] == null ? null : Str::of($row['discount_amount'])->trim(),
                    'discount_amount_tax' => $row['discount_amount_tax'] == null ? null : Str::of($row['discount_amount_tax'])->trim(),
                ]);

            $customer = Customer::updateOrCreate(
                ['email' => $row['email_billing']],
                ['name' => $cudtomer_name ? $cudtomer_name : '',
                'import_id' => $import->id,
                    'channel_id' => $import->channel_id,
                    'company_id' => Auth::user()->company_id,
                    'phone' => $row['phone_billing'] == null ? null : Str::of($row['phone_billing'])->trim(),
                    'address1_2' => $row['address_12_shipping'] == null ? null : Str::of($row['address_12_shipping'])->trim(),
                    'city' => $row['city_shipping'] == null ? null : Str::of($row['city_shipping'])->trim(),
                    'postcode' => $row['postcode_shipping'] == null ? null : Str::of($row['postcode_shipping'])->trim(),
                    'country' => $row['country_code_shipping'] == null ? null : Str::of($row['country_code_shipping'])->trim(),
                    'email' => $row['email_billing'] == null ? null : Str::of($row['email_billing'])->trim(),
                ]);

            $order = Order::updateOrCreate(
                ['order_number' => $row['order_number']],
                [
                    'product_id' => $productTitle ? $productTitle->product_id : null,
                    'order_number' => $row['order_number'] == null ? null : Str::of($row['order_number'])->trim(),
                    'import_id' => $import->id,
                    'customer_id' => $customer ? $customer->id : '',
                    'created_by' => Auth::user() ? Auth::user()->id : '',
                    'company_id' => Auth::user() ? Auth::user()->company_id : '',
                    'channel_id' => $import->channel_id,
                    'order_date' => $date4,
                    'order_status' => $row['order_status'] == null ? null : Str::of($row['order_status'])->trim(),
                    'customer_note' => $row['customer_note'] == null ? null : Str::of($row['customer_note'])->trim(),
                    'billing_customer_name' => $cudtomer_name ? $cudtomer_name : '',
                    'shipping_customer_name' => $shipping_customer_name ? $shipping_customer_name : '',
                    'billing_company' => $row['company_billing'] == null ? null : Str::of($row['company_billing'])->trim(),
                    'billing_address_1_2' => $row['address_12_billing'] == null ? null : Str::of($row['address_12_billing'])->trim(),
                    'billing_city' => $row['city_billing'] == null ? null : Str::of($row['city_billing'])->trim(),
                    'billing_postcode' => $row['postcode_billing'] == null ? null : Str::of($row['postcode_billing'])->trim(),
                    'billing_country' => $row['country_code_billing'] == null ? null : Str::of($row['country_code_billing'])->trim(),
                    'shipping_email' => $row['email_billing'] == null ? null : Str::of($row['email_billing'])->trim(),
                    'billing_phone' => $row['phone_billing'] == null ? null : Str::of($row['phone_billing'])->trim(),
                    'shipping_address_phone' => $row['phone_billing'] == null ? null : Str::of($row['phone_billing'])->trim(),
                    'shipping_address_1' => $row['address_12_shipping'] == null ? null : Str::of($row['address_12_shipping'])->trim(),
                    'shipping_address_city' => $row['city_shipping'] == null ? null : Str::of($row['city_shipping'])->trim(),
                    'shipping_state_code' => $row['state_code_shipping'] == null ? null : Str::of($row['state_code_shipping'])->trim(),
                    'shipping_address_postcode' => $row['postcode_shipping'] == null ? null : Str::of($row['postcode_shipping'])->trim(),
                    'shipping_address_county' => $row['country_code_shipping'] == null ? null : Str::of($row['country_code_shipping'])->trim(),
                    'payment_method_type' => $row['payment_method_title'] == null ? null : Str::of($row['payment_method_title'])->trim(),
                    'cart_discount_amount' => $row['cart_discount_amount'] == null ? null : Str::of($row['cart_discount_amount'])->trim(),
                    'order_subtotal_amount' => $row['order_subtotal_amount'] == null ? null : Str::of($row['order_subtotal_amount'])->trim(),
                    'dispatch_method' => $row['shipping_method_title'] == null ? null : Str::of($row['shipping_method_title'])->trim(),
                    'order_shipping_amount' => $row['order_shipping_amount'] == null ? null : Str::of($row['order_shipping_amount'])->trim(),
                    'order_refund_amount' => $row['order_refund_amount'] == null ? null : Str::of($row['order_refund_amount'])->trim(),
                    'order_total_amount' => $row['order_total_amount'] == null ? null : Str::of($row['order_total_amount'])->trim(),
                    'order_total_tax_amount' => $row['order_total_tax_amount'] == null ? null : Str::of($row['order_total_tax_amount'])->trim(),
                    'sku' => $row['sku'] == null ? null : Str::of($row['sku'])->trim(),
                    'item' => $row['item'] == null ? null : Str::of($row['item'])->trim(),
                    'product_name' => $row['item_name'] == null ? null : Str::of($row['item_name'])->trim(),
                    'quantity' => $row['quantity'] == null ? 1 : Str::of($row['quantity'])->trim(),
                    'item_price' => $row['item_cost'] == null ? null : Str::of($row['item_cost'])->trim(),
                    'coupon_code' => $row['coupon_code'] == null ? null : Str::of($row['coupon_code'])->trim(),
                    'discount_amount' => $row['discount_amount'] == null ? null : Str::of($row['discount_amount'])->trim(),
                    'discount_amount_tax' => $row['discount_amount_tax'] == null ? null : Str::of($row['discount_amount_tax'])->trim(),
                ]);
            $orderItem = OrderItem::updateOrCreate(
                ['order_id' => $order->id, 'product_name' => $row['item_name']],
                ['order_id' => $order->id,
                    'product_id' => $productTitle ? $productTitle->product_id : null,
                    'created_by' => Auth::user() ? Auth::user()->id : '',
                    'return_status' => (isset($row['return_status']) ? $row['return_status'] : ''),
                    'quantity' => $row['quantity'] == null ? 1 : Str::of($row['quantity'])->trim(),
                    'product_name' => $row['item_name'] == null ? null : Str::of($row['item_name'])->trim(),
                    'order_date' => $date4,
                ]);

            $invoice = $order->invoices()->updateOrCreate(
                [
                    'invoiceable_id' => $order->id
                ]
                ,[
                'company_id' => Auth::user()?Auth::user()->company_id:'',
                'customer_id' => $customer->id,
                'supplier_id' => $import->channel_id,
                'reference_number' => $row['order_number'] == null ? 0 : Str::of($row['order_number'])->trim(),
                'invoice_date' =>  $date4,
                'currency' => 'currency_gbp',
                'sub_total' => $row['order_subtotal_amount'] == null ? 0 : Str::of($row['order_subtotal_amount'])->trim(),
                'status' => 'paid',
                'balance' => $row['item_cost'] == null ? 0 : Str::of($row['item_cost'])->trim(),
                'vat' => $row['order_total_tax_amount'] == null ? 0 : Str::of($row['order_total_tax_amount'])->trim(),
                'total' => $row['order_total_amount'] == null ? 0 : Str::of($row['order_total_amount'])->trim(),
                'is_sale' => true,
            ]);
            $invoice->invoice_number = 'INV'.str_pad($invoice->id, 6 , "0",STR_PAD_LEFT);
            $invoice->update();

            $invoiceItem = new InvoiceItem();
            $invoiceItem->company_id = Auth::user()?Auth::user()->company_id:'';
            $invoiceItem->invoice_id = $invoice->id;
            $invoiceItem->product_id = $productTitle ? $productTitle->product_id : null;
            $invoiceItem->currency = 'currency_gbp';
            $invoiceItem->unit_price = $row['item_cost'] == null ? 0 : Str::of($row['item_cost'])->trim();
            $invoiceItem->quantity = $row['quantity'] == null ? 0 : Str::of($row['quantity'])->trim();
            $invoiceItem->total = $row['order_total_amount'] == 0 ? null : Str::of($row['order_total_amount'])->trim();
            $invoiceItem->save();


            $payment = new CompanyPayment();
            $payment->company_id = Auth::user()?Auth::user()->company_id:'';
            $payment->supplier_id = $import->channel_id;
            $payment->invoice_id = $invoice->id;
            $payment->payer_currency_id = 'currency_gbp';
            $payment->total_gbp =  $invoice?$invoice->total:'';
            $payment->payee_currency_id = 'currency_gbp';
            $payment->payment_reference = $row['order_number'] == null ? 0 : Str::of($row['order_number'])->trim();
            $payment->payment_method = 'payment_method_card';
            $payment->amount = $invoice?$invoice->total:'';
            $payment->payee_total = $invoice?$invoice->total:'';
            $payment->payment_date = $date4;
            $payment->save();

//            $activeLog = new ActivityLog;
//            $className = get_class($moduleName);
//            $activeLog->company_id = Auth::user()->company_id;
//            $activeLog->user_id = Auth::user()->id;
//            $activeLog->module_name = $className;
//            $activeLog->activity = 'Import';
//            $activeLog->description = Auth::user()->name . ' ' . 'Import the CSV file';
//            $activeLog->save();

            $warehouse = Warehouse::where('name','Bacup')->orderby('id', 'desc')->first();
            $orderQty = $row['quantity'] ? $row['quantity'] : 1;
            $productStocks = ProductStock::where('product_id', $productTitle->product_id)->where('quantity', '>', '0')
                ->where('company_id', Auth::user() ? Auth::user()->company_id : '')->first();
            $product = Product::where('id', $productTitle->product_id)->first();

            if ($productStocks) {
                $stockLogs = StockLog::create([
                    'company_id' => Auth::user() ? Auth::user()->company_id : '',
                    'order_item_id' => $orderItem->id,
                    'warehouse_id' => $warehouse ? $warehouse->id : 1,
                    'supplier_id' => 1,
                    'product_id' => $productTitle ? $productTitle->product_id : null,
                    'user_id' => Auth::user() ? Auth::user()->id : '',
                    'quantity' => '-' . $orderItem->quantity,
                ]);
                if (isset($product->shipping_method)) {
                    if ($product->shipping_method === 'Tuffnells') {
                        if (isset($orderItem->product_id) && $orderItem->product_id != 'null') {
                            $eventDate = Carbon::now();
                            if ($productStocks->quantity < $orderQty) {
                                $delivery = Delivery::updateOrCreate(
                                    ['company_id' => Auth::user() ? Auth::user()->company_id : '',
                                        'status' => 'pending',
                                    ]);
                                DeliveryItem::updateOrCreate(
                                    ['order_item_id' => $orderItem->id],
                                    ['order_item_id' => $orderItem->id,
                                        'company_id' => Auth::user() ? Auth::user()->company_id : '',
                                        'delivery_id' => $delivery->id,
                                        'order_id' => $order->id,
                                        'delivery_method' => 'Tuffnells',
                                        'delivery_date' => $eventDate,
                                        'status' => 'pending',
                                        'note' => 'Out of stock (quantity ordered: ' . $orderQty . ')'
                                    ]);

                            } else {
                                $delivery = Delivery::updateOrCreate(
                                    ['company_id' => Auth::user() ? Auth::user()->company_id : '',
                                        'status' => 'pending',
                                    ]);
                                DeliveryItem::updateOrCreate(
                                    ['order_item_id' => $orderItem->id],
                                    [
                                        'company_id' => Auth::user() ? Auth::user()->company_id : '',
                                        'order_item_id' => $orderItem->id,
                                        'delivery_id' => $delivery->id,
                                        'order_id' => $order->id,
                                        'delivery_method' => 'Tuffnells',
                                        'delivery_date' => $eventDate,
                                        'status' => 'processing'
                                    ]);
                                $productStocks->quantity = $productStocks->quantity + $stockLogs->quantity;
                                $productStocks->save();

                                $warehouseStock = WarehouseStock::where('product_id', $stockLogs->product_id)->where('warehouse_id', $warehouse->id)
                                    ->where('company_id', Auth::user() ? Auth::user()->company_id : '')->first();
                                if ($warehouseStock) {
                                    $warehouseStock->quantity = $warehouseStock->quantity - $row['quantity'];
                                    $warehouseStock->save();
                                }
                            }

                        }
                    }

//                    if ($product->shipping_method === 'Parcelforce') {
//                        if (isset($orderItem->product_id) && $orderItem->product_id != 'null') {
//
//                            if ($orderItem->product->quantity <= 0) {
//                                DeliveryItem::updateOrCreate(
//                                    ['order_item_id' => $orderItem->id],
//                                    [
//                                        'company_id' => Auth::user() ? Auth::user()->company_id : '',
//                                        'order_item_id' => $orderItem->id,
//                                        'order_id' => $order->id,
//                                        'delivery_method' => 'Parcelforce',
//                                        'status' => 'pending',
//                                        'quantity' => $product->quantity,
//                                        'note' => 'The product is out of stock'
//                                    ]);
//
//                            } else {
//                                $del = DeliveryItem::updateOrCreate(
//                                    ['order_item_id' => $orderItem->id],
//                                    [
//                                        'company_id' => Auth::user() ? Auth::user()->company_id : '',
//                                        'order_item_id' => $orderItem->id,
//                                        'order_id' => $order->id,
//                                        'delivery_method' => 'Tuffnells',
//                                        'status' => 'processing'
//                                    ]);
//                                if ($del->wasRecentlyCreated) {
//                                    $product->decrement('quantity', $orderQty);
//                                }
//
//                            }
//
//                        }
//                    }
                }
            } else {
                if (!$productStocks) {
                    $error = ValidationException::withMessages([
                        'name' => ['Please add "' . $row['item_name'] . '" into the stock log table. The
                        filename is ' . $str . ' and the order number is ' . $row['order_number'] . '.']
                    ]);
                    throw $error;
                }
            }

//            $feedback = Feedback::where('order_id', $order->id)->first();
//            if (!is_array($feedback)) {
//                $feedback = new FeedbackService();
//                $feedback->storeFeedback($customer, $order);
//            }
        }

        Import::where('id', $import->id)->update(['number_of_rows' => count($rows)]);
    }

    /**
     * @return int
     */
    public function headingRow(): int
    {
        return 1;
    }

    /**
     * @return int
     */
    public function chunkSize(): int
    {
        return 200;
    }

    public function defaultFun($module)
    {
        $request = [
            'company_id' => Auth::user()->company_id,
            'user_id' => Auth::user()->id,
            'module' => $module['module'],
            'activity' => $module['activity'],
            'type' => $module['type'],
            'path' => $module['path'],
        ];

        $this->defaultLog($request);
    }
}
