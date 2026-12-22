# API contract rules (implemented from M1.2)
Versioned `/api/v1`; typed error envelope `{error:{code,message,request_id}}`; pagination on lists;
request IDs; idempotency keys required on future checkout/payment/shipment mutations;
auth scopes public/customer/staff strictly separated; OpenAPI generated with schemas/auth/errors/validation in M1.2.
M1.1 implements only `GET /api/v1/health`.
