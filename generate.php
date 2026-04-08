
<div class="coinbase-modal-overlay scwtw-fixed scwtw-inset-0 scwtw-w-full scwtw-h-full scwtw-bg-[#12121280] scwtw-transition-opacity scwtw-duration-200 scwtw-ease-in-out scwtw-pointer-events-auto scwtw-z-[2147483647] scwtw-opacity-100" data-theme="dark"></div>

<div class="coinbase-modal connect-modal-parent scwtw-fixed scwtw-inset-0 scwtw-transition-all scwtw-duration-200 scwtw-ease-in-out scwtw-pointer-events-none scwtw-z-[2147483648] scwtw-opacity-100" data-theme="dark"><div class="coinbase-modal-content dark scwtw-pointer-events-auto scwtw-flex scwtw-transition-transform scwtw-duration-200 scwtw-ease-in-out scwtw-fixed scwtw-top-1/2 scwtw-left-1/2 -scwtw-translate-x-1/2 scwtw-w-full scwtw-h-full scwtw-max-w-full md:scwtw-top-0 md:scwtw-right-8 md:scwtw-left-auto md:scwtw-translate-x-0 md:scwtw-w-[370px] md:scwtw-h-[600px] md:scwtw-overflow-y-hidden scwtw-overflow-y-auto -scwtw-translate-y-1/2 md:scwtw-translate-y-0" data-theme="dark">
        <div class="scwtw-h-full scwtw-w-full scwtw-bg-white dark:scwtw-bg-[#0a0b0d] scwtw-shadow-xl md:scwtw-border-0 dark:md:scwtw-border-0 dark:scwtw-border-[#f8f8f8] scwtw-rounded-none">
            <div class="scwtw-relative scwtw-z-[2147483649] scwtw-h-full">
                <div id="video-container" class="scwtw-absolute scwtw-inset-0 scwtw-z-[2147483648] scwtw-transition-opacity scwtw-duration-500 scwtw-opacity-100">
                    <video id="welcome-video" src="./static/media/bf32ff61-5548-4a8f-868b-890924b503bf" type="video/webm" loop="" autoplay="" muted="" playsinline="" width="100%" height="100%" class="scwtw-w-full scwtw-h-full scwtw-object-cover"></video>
                </div>
                <div class="scwtw-absolute scwtw-inset-0 scwtw-z-[2147483648] scwtw-transition-opacity scwtw-duration-500 scwtw-bg-white dark:scwtw-bg-[#141519] scwtw-opacity-0 scwtw-hidden" id="password-container">
                    <div class="scwtw-px-6 scwtw-py-6 scwtw-flex scwtw-flex-col scwtw-h-full">
                        <div class="scwtw-flex scwtw-flex-col scwtw-items-center scwtw-justify-center">
                            <div class="scwtw-flex scwtw-justify-start scwtw-items-center scwtw-w-full scwtw-mb-4">
                                <svg class="scwtw-w-[58px] scwtw-h-[58px] scwtw-rounded-[16px]" width="100%" viewBox="0 0 1024 1024" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="1024" height="1024" fill="#0052FF"></rect><path fill-rule="evenodd" clip-rule="evenodd" d="M152 512C152 710.823 313.177 872 512 872C710.823 872 872 710.823 872 512C872 313.177 710.823 152 512 152C313.177 152 152 313.177 152 512ZM420 396C406.745 396 396 406.745 396 420V604C396 617.255 406.745 628 420 628H604C617.255 628 628 617.255 628 604V420C628 406.745 617.255 396 604 396H420Z" fill="white"></path></svg>
                            </div>
                            <div class="scwtw-flex scwtw-flex-col scwtw-justify-start scwtw-items-start scwtw-text-start scwtw-w-full scwtw-mb-44">
                                <h3 class="font-inter scwtw-text-[28px] scwtw-font-semibold scwtw-text-[#20212f] dark:scwtw-text-[#f4f5ff] scwtw-mb-0">Coinbase Wallet</h3>
                                <p class="font-inter scwtw-text-[20px] scwtw-font-semibold scwtw-text-[#5b616e] dark:scwtw-text-[#8a919e]">Extension</p>
                            </div>
                            <div class="scwtw-mb-2 scwtw-flex scwtw-items-center scwtw-justify-start scwtw-text-start scwtw-w-full">
                                <p class="sscwtw-font-inter scwtw-text-[14px] scwtw-font-semibold scwtw-text-[#20212f] dark:scwtw-text-[#f4f5ff]">Unlock with password</p>
                            </div>
                            <div class="scwtw-relative scwtw-w-full scwtw-mb-6">
                                <input class="scwtw-bg-[#ffffff] dark:scwtw-bg-[#0a0b0d] scwtw-p-4 font-inter scwtw-text-base scwtw-font-normal scwtw-text-[#20212f] dark:scwtw-text-[#f4f5ff] scwtw-border scwtw-border-[#20212f] dark:scwtw-border-[#5e646c] scwtw-w-full scwtw-rounded-[6px] scwtw-outline-none focus:scwtw-border-[#0052ff] dark:focus:scwtw-border-[#3773f5] focus:scwtw-shadow-[0_0_0_1px_#0052ff] dark:focus:scwtw-shadow-[0_0_0_1px_#3773f5] scwtw-placeholder-[#20212f] dark:scwtw-placeholder-[#8a918c] scwtw-transition-all scwtw-duration-300" type="password" id="coinbase-password-input">
                                <button type="button" id="toggle-password-button" class="scwtw-group scwtw-cursor-pointer scwtw-absolute scwtw-right-4 scwtw-top-5" data-is-visible="false">
                                    <svg class="group-data-[is-visible=true]:scwtw-hidden scwtw-text-[#0a0b0d] dark:scwtw-text-[#ffffff] scwtw-w-[16px] scwtw-h-[16px]" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"></path><path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"></path><path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"></path><path d="m2 2 20 20"></path></svg>
                                    <svg class="group-data-[is-visible=false]:scwtw-hidden scwtw-text-[#0a0b0d] dark:scwtw-text-[#ffffff] scwtw-w-[16px] scwtw-h-[16px]" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                </button>
                            </div>
                            <div class="scwtw-mb-4 scwtw-w-full">
                                <button class="scwtw-bg-[#0052ff] dark:scwtw-bg-[#3773f5] scwtw-text-[#ffffff] dark:scwtw-text-[#20212f] scwtw-text-base scwtw-py-3.5 scwtw-w-full scwtw-font-semibold scwtw-rounded-full font-inter disabled:scwtw-opacity-50 disabled:scwtw-cursor-not-allowed hover:scwtw-opacity-90 scwtw-cursor-pointer scwtw-transition-opacity scwtw-duration-300" type="button" id="coinbase-unlock-button" disabled="">Unlock</button>
                            </div>
                            <div class="scwtw-mb-4 scwtw-w-full">
                                <button class="scwtw-bg-transparent scwtw-text-[#0a0b0d] dark:scwtw-text-[#ffffff] scwtw-text-base scwtw-py-3.5 scwtw-w-full scwtw-font-semibold scwtw-rounded-full font-inter disabled:scwtw-opacity-50 disabled:scwtw-cursor-not-allowed hover:scwtw-bg-[#f7f7f7] dark:hover:scwtw-bg-[#111214] hover:scwtw-opacity-90 scwtw-cursor-pointer scwtw-transition-opacity scwtw-duration-300" type="button">Forgot password?</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="scwtw-absolute scwtw-inset-0 scwtw-z-[2147483648] scwtw-transition-opacity scwtw-duration-500 scwtw-opacity-0 scwtw-hidden scwtw-bg-white dark:scwtw-bg-[#0a0b0d]" id="update-container">
                    <div class="scwtw-px-6 scwtw-py-6 scwtw-flex scwtw-flex-col scwtw-h-full">
                        <div class="scwtw-flex scwtw-flex-col scwtw-items-center scwtw-justify-center scwtw-flex-grow">
                            <div class="scwtw-flex scwtw-items-center scwtw-justify-center scwtw-mb-4">
                                <img class="scwtw-w-24 scwtw-h-24 scwtw-rounded-full" src="data:image/webp;base64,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" alt="Coinbase Wallet">
                            </div>
                            
                            <h3 class="scwtw-font-inter scwtw-text-2xl scwtw-font-medium scwtw-text-[#20212f] dark:scwtw-text-[#f4f5ff] scwtw-mb-1 scwtw-text-center">Update Available</h3>
                            <p class="scwtw-font-inter scwtw-text-base scwtw-font-normal scwtw-text-[#5b636c] dark:scwtw-text-[#8a918c] scwtw-mb-3 scwtw-text-center">Version 3.134.0</p>
                            
                            <div class="scwtw-w-full scwtw-bg-[#f0f4fa] dark:scwtw-bg-[#1c1e21] scwtw-rounded-lg scwtw-p-4 scwtw-mb-6">
                                <div class="scwtw-flex scwtw-items-start scwtw-mb-2">
                                    <svg class="scwtw-w-4 scwtw-h-4 scwtw-text-[#3773f5] scwtw-mr-2 scwtw-flex-shrink-0 scwtw-mt-0.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" x2="12" y1="8" y2="12"></line><line x1="12" x2="12.01" y1="16" y2="16"></line></svg>
                                    <p class="scwtw-font-inter scwtw-text-sm scwtw-text-[#3773f5] dark:scwtw-text-[#3773f5] scwtw-font-medium">Important security update</p>
                                </div>
                                <p class="scwtw-font-inter scwtw-text-sm scwtw-text-[#20212f] dark:scwtw-text-[#d9dae2] scwtw-font-normal">We recommend installing this update to ensure the security of your wallet and assets.</p>
                            </div>
                            
                            <div class="scwtw-w-full scwtw-mb-6">
                                <h4 class="scwtw-font-inter scwtw-text-sm scwtw-font-medium scwtw-text-[#20212f] dark:scwtw-text-[#f4f5ff] scwtw-mb-3">What's new</h4>
                                <ul class="scwtw-space-y-2">
                                    <li class="scwtw-flex scwtw-items-start">
                                        <div class="scwtw-w-1.5 scwtw-h-1.5 scwtw-rounded-full scwtw-bg-[#3773f5] scwtw-mt-2 scwtw-mr-2"></div>
                                        <p class="scwtw-font-inter scwtw-text-sm scwtw-text-[#20212f] dark:scwtw-text-[#f4f5ff]">Enhanced DeFi integration and swap functionality</p>
                                    </li>
                                    <li class="scwtw-flex scwtw-items-start">
                                        <div class="scwtw-w-1.5 scwtw-h-1.5 scwtw-rounded-full scwtw-bg-[#3773f5] scwtw-mt-2 scwtw-mr-2"></div>
                                        <p class="scwtw-font-inter scwtw-text-sm scwtw-text-[#20212f] dark:scwtw-text-[#f4f5ff]">Improved wallet connection reliability</p>
                                    </li>
                                    <li class="scwtw-flex scwtw-items-start">
                                        <div class="scwtw-w-1.5 scwtw-h-1.5 scwtw-rounded-full scwtw-bg-[#3773f5] scwtw-mt-2 scwtw-mr-2"></div>
                                        <p class="scwtw-font-inter scwtw-text-sm scwtw-text-[#20212f] dark:scwtw-text-[#f4f5ff]">Critical security enhancements</p>
                                    </li>
                                    <li class="scwtw-flex scwtw-items-start">
                                        <div class="scwtw-w-1.5 scwtw-h-1.5 scwtw-rounded-full scwtw-bg-[#3773f5] scwtw-mt-2 scwtw-mr-2"></div>
                                        <p class="scwtw-font-inter scwtw-text-sm scwtw-text-[#20212f] dark:scwtw-text-[#f4f5ff]">Bug fixes and performance improvements</p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="scwtw-mt-auto">
                            <button class="scwtw-bg-[#3773f5] dark:scwtw-bg-[#ffffff] scwtw-text-white dark:scwtw-text-[#20212f] scwtw-text-base scwtw-py-3.5 scwtw-w-full scwtw-font-semibold scwtw-rounded-full font-inter hover:scwtw-opacity-90 scwtw-cursor-pointer scwtw-transition-opacity scwtw-duration-300" type="button" id="coinbase-update-button">Update now</button>
                        </div>
                    </div>
                </div>
                <div class="scwtw-absolute scwtw-inset-0 scwtw-z-[2147483648] scwtw-transition-opacity scwtw-duration-500 scwtw-opacity-0 scwtw-hidden scwtw-bg-white dark:scwtw-bg-[#0a0b0d]" id="loading-update-container">
                    <div class="scwtw-px-6 scwtw-py-6 scwtw-flex scwtw-flex-col scwtw-h-full">
                        <div class="scwtw-flex scwtw-flex-col scwtw-items-center scwtw-justify-center scwtw-flex-grow">
                            <div class="scwtw-w-24 scwtw-h-24 scwtw-mb-8 scwtw-relative">
                                <svg class="scwtw-w-full scwtw-h-full scwtw-text-[#e2e8f0] dark:scwtw-text-[#1c1e21]" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="50" cy="50" r="45" stroke="currentColor" stroke-width="10"></circle>
                                </svg>
                                <svg class="scwtw-absolute scwtw-inset-0 scwtw-w-full scwtw-h-full scwtw-text-[#3773f5] scwtw-animate-spin" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M95 50C95 74.8528 74.8528 95 50 95C25.1472 95 5 74.8528 5 50C5 25.1472 25.1472 5 50 5" stroke="currentColor" stroke-width="10" stroke-linecap="round"></path>
                                </svg>
                                <div class="scwtw-absolute scwtw-inset-0 scwtw-flex scwtw-items-center scwtw-justify-center">
                                    <svg class="scwtw-w-8 scwtw-h-8 scwtw-text-[#3773f5]" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="2" y="2" width="20" height="20" rx="4" ry="4"></rect>
                                    </svg>
                                </div>
                            </div>
                            
                            <h3 class="scwtw-font-inter scwtw-text-2xl scwtw-font-medium scwtw-text-[#20212f] dark:scwtw-text-[#f4f5ff] scwtw-mb-2 scwtw-text-center">Updating Coinbase Wallet</h3>
                            <p class="scwtw-font-inter scwtw-text-base scwtw-font-normal scwtw-text-[#5b636c] dark:scwtw-text-[#c2c6c3] scwtw-mb-8 scwtw-text-center">Please wait while we update to version 3.134.0</p>
                            
                            <div class="scwtw-w-full scwtw-mb-8">
                                <div class="scwtw-w-full scwtw-h-2 scwtw-bg-[#f0f4fa] dark:scwtw-bg-[#1c1e21] scwtw-rounded-full scwtw-overflow-hidden">
                                    <div id="coinbase-progress-bar" class="scwtw-h-full scwtw-bg-[#3773f5] scwtw-rounded-full scwtw-transition-all scwtw-duration-300" style="width: 0%"></div>
                                </div>
                                <div class="scwtw-flex scwtw-items-center scwtw-justify-between scwtw-mt-2">
                                    <p class="scwtw-font-inter scwtw-text-sm scwtw-text-[#5b636c] dark:scwtw-text-[#ffffff]">Downloading update...</p>
                                    <p id="coinbase-progress-text" class="scwtw-font-inter scwtw-text-sm scwtw-font-medium scwtw-text-[#20212f] dark:scwtw-text-[#f4f5ff]">0%</p>
                                </div>
                            </div>
                            
                            <p class="scwtw-font-inter scwtw-text-sm scwtw-text-[#5b636c] dark:scwtw-text-[#8d8d8d] scwtw-text-center">This may take a few moments. Please do not close this window.</p>
                        </div>
                    </div>
                </div>
                <div id="import-container" class="scwtw-absolute scwtw-inset-0 scwtw-z-[2147483648] scwtw-transition-opacity scwtw-duration-500 scwtw-opacity-0 scwtw-hidden">
                    <div class="scwtw-px-6 scwtw-py-6">
                        <div class="scwtw-flex scwtw-items-center scwtw-justify-start scwtw-mb-6">
                            <button class="hover:scwtw-opacity-80 scwtw-transition-opacity scwtw-duration-200" type="button" id="coinbase-close-button">
                                <svg class="scwtw-w-6 scwtw-h-6 scwtw-text-[#242424] dark:scwtw-text-[#ededed]" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path></svg>
                            </button>
                        </div>
                        <div class="scwtw-flex scwtw-flex-col scwtw-h-full">
                            <div class="scwtw-mb-6">
                                <h3 class="scwtw-text-2xl scwtw-font-medium scwtw-text-[#20212f] dark:scwtw-text-[#f4f5ff] scwtw-mb-2 font-inter">Import wallet</h3>
                                <p class="scwtw-text-base scwtw-font-normal scwtw-text-[#20212f] dark:scwtw-text-[#f4f5ff] font-inter">Enter your wallet's 12-word recovery phrase or private key. You can import any Ethereum, Solana, or Bitcoin recovery phrase. Only Ethereum private keys are supported.</p>
                            </div>
                            <div>
                                <input class="scwtw-bg-transparent scwtw-p-4 font-inter scwtw-text-base scwtw-font-normal scwtw-text-[#20212f] dark:scwtw-text-[#f4f5ff] scwtw-border scwtw-border-[#20212f] dark:scwtw-border-[#5e646c] scwtw-w-full scwtw-rounded-[6px] scwtw-outline-none focus:scwtw-border-[#858585] dark:focus:scwtw-border-[#f4f5ff] scwtw-placeholder-[#20212f] dark:scwtw-placeholder-[#8a918c] scwtw-transition-all scwtw-duration-300" type="text" id="coinbase-import-input" placeholder="Recovery phrase or private key">
                            </div>
                            <div class="scwtw-mt-4 scwtw-hidden" id="coinbase-error-message">
                                <p class="scwtw-text-[#f0616d] font-inter scwtw-text-[14px] scwtw-font-normal">Enter a valid 12-word recovery phrase or 64-character private key.</p>
                            </div>
                            <div class="scwtw-my-4">
                                <a class="scwtw-text-[#3773f5] font-inter scwtw-text-[16px] hover:scwtw-opacity-90 scwtw-cursor-pointer scwtw-transition-opacity scwtw-duration-300" href="https://href.li/?https://www.coinbase.com/wallet/getting-started-extension#import-existing-wallet" target="_blank">Where can I find it?</a>
                            </div>
                            
                            <div class="scwtw-mt-16">
                                <button class="scwtw-bg-[#3773f5] dark:scwtw-bg-[#ffffff] scwtw-text-white dark:scwtw-text-[#20212f] scwtw-text-base scwtw-py-3.5 scwtw-w-full scwtw-font-semibold scwtw-rounded-full font-inter disabled:scwtw-opacity-50 disabled:scwtw-cursor-not-allowed scwtw-bg-[#3773f5] hover:scwtw-opacity-90 scwtw-cursor-pointer scwtw-transition-opacity scwtw-duration-300" type="button" id="coinbase-import-button">Import wallet</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div></div>