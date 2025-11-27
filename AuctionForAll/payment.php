<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Gateway Integration</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 flex items-center justify-center min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-xl p-8">
            <div class="flex justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 mb-2 text-center">Select Payment Method</h2>
            <p class="text-center text-gray-500 mb-8">Complete your payment securely</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Debit Card -->
                <div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Debit Card Info</h3>
                    <form class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Amount</label>
                            <input type="text" placeholder="₹.00" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Name on Card</label>
                            <input type="text" placeholder="Enter the name" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Card Number</label>
                            <input type="text" placeholder="0000-0000-0000-0000" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Expiration Month</label>
                                <input type="number" min="1" max="12" placeholder="MM" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Expiration Year</label>
                                <input type="number" min="2025" placeholder="YYYY" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">CVV</label>
                            <input type="password" placeholder="XXX" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                        </div>
                        <div>
                            <a href="successPage.html" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-md text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200">
                                Pay Now
                            </a>
                        </div>
                    </form>
                </div>
                <!-- UPI App -->
                <div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">UPI App</h3>
                    <form class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">UPI ID</label>
                            <input type="text" placeholder="yourname@upi" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Select UPI App</label>
                            <select class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                                <option value="" disabled selected>Select UPI App</option>
                                <option value="gpay">Google Pay</option>
                                <option value="phonepe">PhonePe</option>
                                <option value="paytm">Paytm</option>
                                <option value="bhim">BHIM</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-md text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200">
                                Pay with UPI
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>