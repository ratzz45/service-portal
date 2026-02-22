<style>
    .invoice-box { max-width: 800px; margin: auto; padding: 30px; font-family: 'Helvetica', 'Arial', sans-serif; color: #555; }
    .header { display: flex; justify-content: space-between; margin-bottom: 20px; }
    .logo { color: #d4a373; font-size: 28px; text-transform: uppercase; font-weight: bold; }
    .invoice-details { text-align: right; }
    .customer-info { margin-bottom: 40px; }
    .items-table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; }
    .items-table th { background: #eee; border-bottom: 1px solid #ddd; padding: 10px; }
    .items-table td { padding: 10px; border-bottom: 1px solid #eee; }
    .totals { margin-top: 20px; text-align: right; }
    .footer { margin-top: 50px; text-align: center; font-size: 12px; }
    .barcode {
        color: #000000;
    }

.qr-container {
    padding: 10px;
    background-color: #fff;
    display: inline-block;
}
</style>

<div class="invoice-box">
    <div class="header">
        <div class="logo">
           <img src="{{logo_base64}}" width="150" height="auto" alt="Logo"  />
         </div>
         <div class="invoice-details">
             {{qr_code}}
                <br>
            <strong>Tax Invoice #{{order_number}}</strong><br> Date: {{order_date}} 
           
        </div>
    </div>

    <div class="customer-info">
        <strong>CUSTOMER</strong><br> {{customer_name}}<br> {{customer_phone}} </div>

    <table class="items-table">
        <thead>
            <tr>
                <th>ITEMS</th> <th>PRICE</th>
                <th>QTY</th>
                <th>ITEM TOTAL</th>
            </tr>
        </thead>
        <tbody>
            {{item_loop}} </tbody>
    </table>

    <div class="totals">
        <p>Subtotal: {{subtotal}}</p> <p>VAT (5%): {{vat_amount}}</p> <h3>TOTAL (AED): {{total_aed}}</h3> </div>

    <div class="footer">
        <p>PAYMENT METHOD: {{payment_method}}</p> <p>{{thank_you_note}}</p> <strong>Lili Floral Boutique</strong><br> TRN No.: 104767485600003<br> UAE, Dubai, AlKhawaneej 2 | info@lilifloral.ae </div>
</div>