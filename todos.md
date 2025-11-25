# LaravelCasts - Todos

## Guest can
* See courses overview(page) ✅
* See course details(page) ✅
* Purchase a course

## Member can
* Log In(page) ✅ 
* See purchased courses(page) ✅
* Watch Purchased course(page) ✅

## Admin can
* Tweet about a new course release

## Valid Payload
{
"event_id": "evt_01k5w7wzmc42c8sn3zyeqne1t4",
"event_type": "transaction.completed",
"occurred_at": "2025-09-23T21:32:59.916723Z",
"notification_id": "ntf_01k5w7x072f40x60qvw0d5ynzh",
"data": {
"id": "txn_01k5w7w8ks9et5x73h2341qvtm",
"items": [
{
"price": {
"id": "pri_01k5w0qfccqsc6yk5nsg8vq6s8",
"name": null,
"type": "standard",
"status": "active",
"quantity": {
"maximum": 10,
"minimum": 1
},
"tax_mode": "internal",
"created_at": "2025-09-23T19:27:39.404052Z",
"product_id": "pro_01k5w0p8vvq498mrv2a2d8pe97",
"unit_price": {
"amount": "100",
"currency_code": "USD"
},
"updated_at": "2025-09-23T19:27:39.404052Z",
"custom_data": null,
"description": "One Time Purchase",
"trial_period": null,
"billing_cycle": null,
"unit_price_overrides": []
},
"price_id": "pri_01k5w0qfccqsc6yk5nsg8vq6s8",
"quantity": 1,
"proration": null
}
],
"origin": "web",
"status": "completed",
"details": {
"totals": {
"fee": "55",
"tax": "14",
"total": "100",
"credit": "0",
"balance": "0",
"discount": "0",
"earnings": "31",
"subtotal": "86",
"grand_total": "100",
"currency_code": "USD",
"credit_to_balance": "0"
},
"line_items": [
{
"id": "txnitm_01k5w7wdq41q21kace7wak114a",
"totals": {
"tax": "14",
"total": "100",
"discount": "0",
"subtotal": "86"
},
"product": {
"id": "pro_01k5w0p8vvq498mrv2a2d8pe97",
"name": "Laravel For Beginners Course",
"type": "standard",
"status": "active",
"image_url": "",
"created_at": "2025-09-23T19:26:59.963Z",
"updated_at": "2025-09-23T19:26:59.963Z",
"custom_data": null,
"description": "",
"tax_category": "standard"
},
"price_id": "pri_01k5w0qfccqsc6yk5nsg8vq6s8",
"quantity": 1,
"tax_rate": "0.16",
"unit_totals": {
"tax": "14",
"total": "100",
"discount": "0",
"subtotal": "86"
}
}
],
"payout_totals": {
"fee": "55",
"tax": "14",
"total": "100",
"credit": "0",
"balance": "0",
"discount": "0",
"earnings": "31",
"fee_rate": "0.05",
"subtotal": "86",
"grand_total": "100",
"currency_code": "USD",
"exchange_rate": "1",
"credit_to_balance": "0"
},
"tax_rates_used": [
{
"totals": {
"tax": "14",
"total": "100",
"discount": "0",
"subtotal": "86"
},
"tax_rate": "0.16"
}
],
"adjusted_totals": {
"fee": "55",
"tax": "14",
"total": "100",
"earnings": "31",
"subtotal": "86",
"grand_total": "100",
"currency_code": "USD"
}
},
"checkout": {
"url": "https://3kaqcfhsfc.sharedwithexpose.com/?_ptxn=txn_01k5w7w8ks9et5x73h2341qvtm"
},
"payments": [
{
"amount": "100",
"status": "captured",
"created_at": "2025-09-23T21:32:55.302446Z",
"error_code": null,
"captured_at": "2025-09-23T21:32:57.429208Z",
"method_details": {
"card": {
"type": "visa",
"last4": "5556",
"expiry_year": 2026,
"expiry_month": 2,
"cardholder_name": "Alfred Muinde"
},
"type": "card"
},
"payment_method_id": "paymtd_01k5w7wv3fw6hb62a8d09wk872",
"payment_attempt_id": "039db88e-0311-4a34-83a8-6e777ec014e2",
"stored_payment_method_id": "ac79477c-a514-4f8a-981c-6f1224529402"
}
],
"billed_at": "2025-09-23T21:32:57.690162Z",
"address_id": "add_01k5w7wdenzzrm3qfw6t34stb4",
"created_at": "2025-09-23T21:32:36.383395Z",
"invoice_id": "inv_01k5w7wxqkxh5kn2kacfesccqh",
"revised_at": null,
"updated_at": "2025-09-23T21:32:59.912094624Z",
"business_id": null,
"custom_data": null,
"customer_id": "ctm_01k5w4p6egcycq6h3n5efm2xqk",
"discount_id": null,
"currency_code": "USD",
"billing_period": null,
"invoice_number": "72450-10003",
"billing_details": null,
"collection_mode": "automatic",
"subscription_id": null
}
}
