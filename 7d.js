const crypto = require("crypto");
let hash = crypto.createHash("sha256").update("hello").digest("hex");
console.log(hash);
