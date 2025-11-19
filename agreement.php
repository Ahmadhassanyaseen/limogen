<?php


// Check if form was submitted or if data is available
if (isset($_GET['id'])) {

    $data['id'] = $_GET['id'];
    $data['action'] = "get_lead";
$api_url = 'http://localhost/suitecrm7/index.php?entryPoint=CustomEntryPoint';
$curl = curl_init($api_url);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_HEADER, false);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
$response = curl_exec($curl);
curl_close($curl);
// print_r($response);
$lead =  json_decode($response, true);
// print_r($lead);
    

   
}

// Helper functions

?>

<!DOCTYPE html>
<html lang="en-US">
<head>
       <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="format-detection" content="telephone=no" />
    <link rel="profile" href="//gmpg.org/xfn/11" />
    <link rel="pingback" href="https://blackpearllimousine.com/xmlrpc.php" />
    <meta name='robots' content='index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' />
    <style>
        img:is([sizes="auto" i], [sizes^="auto," i]) {
            contain-intrinsic-size: 3000px 1500px
        }
    </style>

    <!-- This site is optimized with the Yoast SEO plugin v22.0 - https://yoast.com/wordpress/plugins/seo/ -->
    <title>Home - Black Pearl Limousine</title>
     <!-- <script src="https://cdn.jsdelivr.net/npm/fontello@0.5.0/lib/fontello.min.js"></script> -->
    <link rel="canonical" href="https://blackpearllimousine.com/" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Home - Black Pearl Limousine" />
    <meta property="og:url" content="https://blackpearllimousine.com/" />
    <meta property="og:site_name" content="Black Pearl Limousine" />
    <meta property="article:publisher" content="http://www.facebook.com/BlackPearlLimos.ReliableTransportation/" />
    <meta property="article:modified_time" content="2025-03-12T18:56:35+00:00" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@BlackPearlLimo1" />
   
    <script type="application/ld+json" class="yoast-schema-graph">
        {
            "@context": "https://schema.org",
            "@graph": [{
                "@type": "WebPage",
                "@id": "https://blackpearllimousine.com/",
                "url": "https://blackpearllimousine.com/",
                "name": "Home - Black Pearl Limousine",
                "isPartOf": {
                    "@id": "https://blackpearllimousine.com/#website"
                },
                "datePublished": "2015-11-18T08:37:53+00:00",
                "dateModified": "2025-03-12T18:56:35+00:00",
                "breadcrumb": {
                    "@id": "https://blackpearllimousine.com/#breadcrumb"
                },
                "inLanguage": "en-US",
                "potentialAction": [{
                    "@type": "ReadAction",
                    "target": ["https://blackpearllimousine.com/"]
                }]
            }, {
                "@type": "BreadcrumbList",
                "@id": "https://blackpearllimousine.com/#breadcrumb",
                "itemListElement": [{
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Home"
                }]
            }, {
                "@type": "WebSite",
                "@id": "https://blackpearllimousine.com/#website",
                "url": "https://blackpearllimousine.com/",
                "name": "Black Pearl Limousine",
                "description": "Delivering a first class experience.",
                "potentialAction": [{
                    "@type": "SearchAction",
                    "target": {
                        "@type": "EntryPoint",
                        "urlTemplate": "https://blackpearllimousine.com/?s={search_term_string}"
                    },
                    "query-input": "required name=search_term_string"
                }],
                "inLanguage": "en-US"
            }]
        }
    </script>
    <!-- / Yoast SEO plugin. -->


    <link rel='dns-prefetch' href='//fonts.googleapis.com' />
    <link rel='dns-prefetch' href='//use.fontawesome.com' />
    <link rel="alternate" type="application/rss+xml" title="Black Pearl Limousine &raquo; Feed" href="feed/" />
    <link rel="alternate" type="application/rss+xml" title="Black Pearl Limousine &raquo; Comments Feed" href="comments/feed/" />
    <link rel="alternate" type="text/calendar" title="Black Pearl Limousine &raquo; iCal Feed" href="events/?ical=1" />
    <script type="text/javascript">
        /* <![CDATA[ */
        window._wpemojiSettings = {
            "baseUrl": "https:\/\/s.w.org\/images\/core\/emoji\/16.0.1\/72x72\/",
            "ext": ".png",
            "svgUrl": "https:\/\/s.w.org\/images\/core\/emoji\/16.0.1\/svg\/",
            "svgExt": ".svg",
            "source": {
                "concatemoji": "https:\/\/blackpearllimousine.com\/wp-includes\/js\/wp-emoji-release.min.js?ver=6.8.3"
            }
        };
        /*! This file is auto-generated */
        ! function(s, n) {
            var o, i, e;

            function c(e) {
                try {
                    var t = {
                        supportTests: e,
                        timestamp: (new Date).valueOf()
                    };
                    sessionStorage.setItem(o, JSON.stringify(t))
                } catch (e) {}
            }

            function p(e, t, n) {
                e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(t, 0, 0);
                var t = new Uint32Array(e.getImageData(0, 0, e.canvas.width, e.canvas.height).data),
                    a = (e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(n, 0, 0), new Uint32Array(e.getImageData(0, 0, e.canvas.width, e.canvas.height).data));
                return t.every(function(e, t) {
                    return e === a[t]
                })
            }

            function u(e, t) {
                e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(t, 0, 0);
                for (var n = e.getImageData(16, 16, 1, 1), a = 0; a < n.data.length; a++)
                    if (0 !== n.data[a]) return !1;
                return !0
            }

            function f(e, t, n, a) {
                switch (t) {
                    case "flag":
                        return n(e, "\ud83c\udff3\ufe0f\u200d\u26a7\ufe0f", "\ud83c\udff3\ufe0f\u200b\u26a7\ufe0f") ? !1 : !n(e, "\ud83c\udde8\ud83c\uddf6", "\ud83c\udde8\u200b\ud83c\uddf6") && !n(e, "\ud83c\udff4\udb40\udc67\udb40\udc62\udb40\udc65\udb40\udc6e\udb40\udc67\udb40\udc7f", "\ud83c\udff4\u200b\udb40\udc67\u200b\udb40\udc62\u200b\udb40\udc65\u200b\udb40\udc6e\u200b\udb40\udc67\u200b\udb40\udc7f");
                    case "emoji":
                        return !a(e, "\ud83e\udedf")
                }
                return !1
            }

            function g(e, t, n, a) {
                var r = "undefined" != typeof WorkerGlobalScope && self instanceof WorkerGlobalScope ? new OffscreenCanvas(300, 150) : s.createElement("canvas"),
                    o = r.getContext("2d", {
                        willReadFrequently: !0
                    }),
                    i = (o.textBaseline = "top", o.font = "600 32px Arial", {});
                return e.forEach(function(e) {
                    i[e] = t(o, e, n, a)
                }), i
            }

            function t(e) {
                var t = s.createElement("script");
                t.src = e, t.defer = !0, s.head.appendChild(t)
            }
            "undefined" != typeof Promise && (o = "wpEmojiSettingsSupports", i = ["flag", "emoji"], n.supports = {
                everything: !0,
                everythingExceptFlag: !0
            }, e = new Promise(function(e) {
                s.addEventListener("DOMContentLoaded", e, {
                    once: !0
                })
            }), new Promise(function(t) {
                var n = function() {
                    try {
                        var e = JSON.parse(sessionStorage.getItem(o));
                        if ("object" == typeof e && "number" == typeof e.timestamp && (new Date).valueOf() < e.timestamp + 604800 && "object" == typeof e.supportTests) return e.supportTests
                    } catch (e) {}
                    return null
                }();
                if (!n) {
                    if ("undefined" != typeof Worker && "undefined" != typeof OffscreenCanvas && "undefined" != typeof URL && URL.createObjectURL && "undefined" != typeof Blob) try {
                        var e = "postMessage(" + g.toString() + "(" + [JSON.stringify(i), f.toString(), p.toString(), u.toString()].join(",") + "));",
                            a = new Blob([e], {
                                type: "text/javascript"
                            }),
                            r = new Worker(URL.createObjectURL(a), {
                                name: "wpTestEmojiSupports"
                            });
                        return void(r.onmessage = function(e) {
                            c(n = e.data), r.terminate(), t(n)
                        })
                    } catch (e) {}
                    c(n = g(i, f, p, u))
                }
                t(n)
            }).then(function(e) {
                for (var t in e) n.supports[t] = e[t], n.supports.everything = n.supports.everything && n.supports[t], "flag" !== t && (n.supports.everythingExceptFlag = n.supports.everythingExceptFlag && n.supports[t]);
                n.supports.everythingExceptFlag = n.supports.everythingExceptFlag && !n.supports.flag, n.DOMReady = !1, n.readyCallback = function() {
                    n.DOMReady = !0
                }
            }).then(function() {
                return e
            }).then(function() {
                var e;
                n.supports.everything || (n.readyCallback(), (e = n.source || {}).concatemoji ? t(e.concatemoji) : e.wpemoji && e.twemoji && (t(e.twemoji), t(e.wpemoji)))
            }))
        }((window, document), window._wpemojiSettings);
        /* ]]> */
    </script>
    <link rel='stylesheet' id='layerslider-css' href='wp-content/plugins/LayerSlider/assets/static/layerslider/css/layerslider.css?ver=7.2.1' type='text/css' media='all' />
    <style id='wp-emoji-styles-inline-css' type='text/css'>
        img.wp-smiley,
        img.emoji {
            display: inline !important;
            border: none !important;
            box-shadow: none !important;
            height: 1em !important;
            width: 1em !important;
            margin: 0 0.07em !important;
            vertical-align: -0.1em !important;
            background: none !important;
            padding: 0 !important;
        }
    </style>
    <link rel='stylesheet' id='wp-block-library-css' href='wp-includes/css/dist/block-library/style.min.css?ver=6.8.3' type='text/css' media='all' />
    <style id='classic-theme-styles-inline-css' type='text/css'>
        /*! This file is auto-generated */

        .wp-block-button__link {
            color: #fff;
            background-color: #32373c;
            border-radius: 9999px;
            box-shadow: none;
            text-decoration: none;
            padding: calc(.667em + 2px) calc(1.333em + 2px);
            font-size: 1.125em
        }

        .wp-block-file__button {
            background: #32373c;
            color: #fff;
            text-decoration: none
        }
    </style>
    <style id='global-styles-inline-css' type='text/css'>
        :root {
            --wp--preset--aspect-ratio--square: 1;
            --wp--preset--aspect-ratio--4-3: 4/3;
            --wp--preset--aspect-ratio--3-4: 3/4;
            --wp--preset--aspect-ratio--3-2: 3/2;
            --wp--preset--aspect-ratio--2-3: 2/3;
            --wp--preset--aspect-ratio--16-9: 16/9;
            --wp--preset--aspect-ratio--9-16: 9/16;
            --wp--preset--color--black: #000000;
            --wp--preset--color--cyan-bluish-gray: #abb8c3;
            --wp--preset--color--white: #ffffff;
            --wp--preset--color--pale-pink: #f78da7;
            --wp--preset--color--vivid-red: #cf2e2e;
            --wp--preset--color--luminous-vivid-orange: #ff6900;
            --wp--preset--color--luminous-vivid-amber: #fcb900;
            --wp--preset--color--light-green-cyan: #7bdcb5;
            --wp--preset--color--vivid-green-cyan: #00d084;
            --wp--preset--color--pale-cyan-blue: #8ed1fc;
            --wp--preset--color--vivid-cyan-blue: #0693e3;
            --wp--preset--color--vivid-purple: #9b51e0;
            --wp--preset--color--color-1: #6a6a6a;
            --wp--preset--color--color-2: #b99470;
            --wp--preset--color--color-3: #999999;
            --wp--preset--color--color-4: #1c1c1c;
            --wp--preset--color--color-5: #ffffff;
            --wp--preset--color--color-6: #f5f5f5;
            --wp--preset--color--color-7: #dddddd;
            --wp--preset--gradient--vivid-cyan-blue-to-vivid-purple: linear-gradient(135deg, rgba(6, 147, 227, 1) 0%, rgb(155, 81, 224) 100%);
            --wp--preset--gradient--light-green-cyan-to-vivid-green-cyan: linear-gradient(135deg, rgb(122, 220, 180) 0%, rgb(0, 208, 130) 100%);
            --wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange: linear-gradient(135deg, rgba(252, 185, 0, 1) 0%, rgba(255, 105, 0, 1) 100%);
            --wp--preset--gradient--luminous-vivid-orange-to-vivid-red: linear-gradient(135deg, rgba(255, 105, 0, 1) 0%, rgb(207, 46, 46) 100%);
            --wp--preset--gradient--very-light-gray-to-cyan-bluish-gray: linear-gradient(135deg, rgb(238, 238, 238) 0%, rgb(169, 184, 195) 100%);
            --wp--preset--gradient--cool-to-warm-spectrum: linear-gradient(135deg, rgb(74, 234, 220) 0%, rgb(151, 120, 209) 20%, rgb(207, 42, 186) 40%, rgb(238, 44, 130) 60%, rgb(251, 105, 98) 80%, rgb(254, 248, 76) 100%);
            --wp--preset--gradient--blush-light-purple: linear-gradient(135deg, rgb(255, 206, 236) 0%, rgb(152, 150, 240) 100%);
            --wp--preset--gradient--blush-bordeaux: linear-gradient(135deg, rgb(254, 205, 165) 0%, rgb(254, 45, 45) 50%, rgb(107, 0, 62) 100%);
            --wp--preset--gradient--luminous-dusk: linear-gradient(135deg, rgb(255, 203, 112) 0%, rgb(199, 81, 192) 50%, rgb(65, 88, 208) 100%);
            --wp--preset--gradient--pale-ocean: linear-gradient(135deg, rgb(255, 245, 203) 0%, rgb(182, 227, 212) 50%, rgb(51, 167, 181) 100%);
            --wp--preset--gradient--electric-grass: linear-gradient(135deg, rgb(202, 248, 128) 0%, rgb(113, 206, 126) 100%);
            --wp--preset--gradient--midnight: linear-gradient(135deg, rgb(2, 3, 129) 0%, rgb(40, 116, 252) 100%);
            --wp--preset--font-size--small: 13px;
            --wp--preset--font-size--medium: 20px;
            --wp--preset--font-size--large: 36px;
            --wp--preset--font-size--x-large: 42px;
            --wp--preset--spacing--20: 0.44rem;
            --wp--preset--spacing--30: 0.67rem;
            --wp--preset--spacing--40: 1rem;
            --wp--preset--spacing--50: 1.5rem;
            --wp--preset--spacing--60: 2.25rem;
            --wp--preset--spacing--70: 3.38rem;
            --wp--preset--spacing--80: 5.06rem;
            --wp--preset--shadow--natural: 6px 6px 9px rgba(0, 0, 0, 0.2);
            --wp--preset--shadow--deep: 12px 12px 50px rgba(0, 0, 0, 0.4);
            --wp--preset--shadow--sharp: 6px 6px 0px rgba(0, 0, 0, 0.2);
            --wp--preset--shadow--outlined: 6px 6px 0px -3px rgba(255, 255, 255, 1), 6px 6px rgba(0, 0, 0, 1);
            --wp--preset--shadow--crisp: 6px 6px 0px rgba(0, 0, 0, 1);
        }

        :where(.is-layout-flex) {
            gap: 0.5em;
        }

        :where(.is-layout-grid) {
            gap: 0.5em;
        }

        body .is-layout-flex {
            display: flex;
        }

        .is-layout-flex {
            flex-wrap: wrap;
            align-items: center;
        }

        .is-layout-flex> :is(*, div) {
            margin: 0;
        }

        body .is-layout-grid {
            display: grid;
        }

        .is-layout-grid> :is(*, div) {
            margin: 0;
        }

        :where(.wp-block-columns.is-layout-flex) {
            gap: 2em;
        }

        :where(.wp-block-columns.is-layout-grid) {
            gap: 2em;
        }

        :where(.wp-block-post-template.is-layout-flex) {
            gap: 1.25em;
        }

        :where(.wp-block-post-template.is-layout-grid) {
            gap: 1.25em;
        }

        .has-black-color {
            color: var(--wp--preset--color--black) !important;
        }

        .has-cyan-bluish-gray-color {
            color: var(--wp--preset--color--cyan-bluish-gray) !important;
        }

        .has-white-color {
            color: var(--wp--preset--color--white) !important;
        }

        .has-pale-pink-color {
            color: var(--wp--preset--color--pale-pink) !important;
        }

        .has-vivid-red-color {
            color: var(--wp--preset--color--vivid-red) !important;
        }

        .has-luminous-vivid-orange-color {
            color: var(--wp--preset--color--luminous-vivid-orange) !important;
        }

        .has-luminous-vivid-amber-color {
            color: var(--wp--preset--color--luminous-vivid-amber) !important;
        }

        .has-light-green-cyan-color {
            color: var(--wp--preset--color--light-green-cyan) !important;
        }

        .has-vivid-green-cyan-color {
            color: var(--wp--preset--color--vivid-green-cyan) !important;
        }

        .has-pale-cyan-blue-color {
            color: var(--wp--preset--color--pale-cyan-blue) !important;
        }

        .has-vivid-cyan-blue-color {
            color: var(--wp--preset--color--vivid-cyan-blue) !important;
        }

        .has-vivid-purple-color {
            color: var(--wp--preset--color--vivid-purple) !important;
        }

        .has-black-background-color {
            background-color: var(--wp--preset--color--black) !important;
        }

        .has-cyan-bluish-gray-background-color {
            background-color: var(--wp--preset--color--cyan-bluish-gray) !important;
        }

        .has-white-background-color {
            background-color: var(--wp--preset--color--white) !important;
        }

        .has-pale-pink-background-color {
            background-color: var(--wp--preset--color--pale-pink) !important;
        }

        .has-vivid-red-background-color {
            background-color: var(--wp--preset--color--vivid-red) !important;
        }

        .has-luminous-vivid-orange-background-color {
            background-color: var(--wp--preset--color--luminous-vivid-orange) !important;
        }

        .has-luminous-vivid-amber-background-color {
            background-color: var(--wp--preset--color--luminous-vivid-amber) !important;
        }

        .has-light-green-cyan-background-color {
            background-color: var(--wp--preset--color--light-green-cyan) !important;
        }

        .has-vivid-green-cyan-background-color {
            background-color: var(--wp--preset--color--vivid-green-cyan) !important;
        }

        .has-pale-cyan-blue-background-color {
            background-color: var(--wp--preset--color--pale-cyan-blue) !important;
        }

        .has-vivid-cyan-blue-background-color {
            background-color: var(--wp--preset--color--vivid-cyan-blue) !important;
        }

        .has-vivid-purple-background-color {
            background-color: var(--wp--preset--color--vivid-purple) !important;
        }

        .has-black-border-color {
            border-color: var(--wp--preset--color--black) !important;
        }

        .has-cyan-bluish-gray-border-color {
            border-color: var(--wp--preset--color--cyan-bluish-gray) !important;
        }

        .has-white-border-color {
            border-color: var(--wp--preset--color--white) !important;
        }

        .has-pale-pink-border-color {
            border-color: var(--wp--preset--color--pale-pink) !important;
        }

        .has-vivid-red-border-color {
            border-color: var(--wp--preset--color--vivid-red) !important;
        }

        .has-luminous-vivid-orange-border-color {
            border-color: var(--wp--preset--color--luminous-vivid-orange) !important;
        }

        .has-luminous-vivid-amber-border-color {
            border-color: var(--wp--preset--color--luminous-vivid-amber) !important;
        }

        .has-light-green-cyan-border-color {
            border-color: var(--wp--preset--color--light-green-cyan) !important;
        }

        .has-vivid-green-cyan-border-color {
            border-color: var(--wp--preset--color--vivid-green-cyan) !important;
        }

        .has-pale-cyan-blue-border-color {
            border-color: var(--wp--preset--color--pale-cyan-blue) !important;
        }

        .has-vivid-cyan-blue-border-color {
            border-color: var(--wp--preset--color--vivid-cyan-blue) !important;
        }

        .has-vivid-purple-border-color {
            border-color: var(--wp--preset--color--vivid-purple) !important;
        }

        .has-vivid-cyan-blue-to-vivid-purple-gradient-background {
            background: var(--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple) !important;
        }

        .has-light-green-cyan-to-vivid-green-cyan-gradient-background {
            background: var(--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan) !important;
        }

        .has-luminous-vivid-amber-to-luminous-vivid-orange-gradient-background {
            background: var(--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange) !important;
        }

        .has-luminous-vivid-orange-to-vivid-red-gradient-background {
            background: var(--wp--preset--gradient--luminous-vivid-orange-to-vivid-red) !important;
        }

        .has-very-light-gray-to-cyan-bluish-gray-gradient-background {
            background: var(--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray) !important;
        }

        .has-cool-to-warm-spectrum-gradient-background {
            background: var(--wp--preset--gradient--cool-to-warm-spectrum) !important;
        }

        .has-blush-light-purple-gradient-background {
            background: var(--wp--preset--gradient--blush-light-purple) !important;
        }

        .has-blush-bordeaux-gradient-background {
            background: var(--wp--preset--gradient--blush-bordeaux) !important;
        }

        .has-luminous-dusk-gradient-background {
            background: var(--wp--preset--gradient--luminous-dusk) !important;
        }

        .has-pale-ocean-gradient-background {
            background: var(--wp--preset--gradient--pale-ocean) !important;
        }

        .has-electric-grass-gradient-background {
            background: var(--wp--preset--gradient--electric-grass) !important;
        }

        .has-midnight-gradient-background {
            background: var(--wp--preset--gradient--midnight) !important;
        }

        .has-small-font-size {
            font-size: var(--wp--preset--font-size--small) !important;
        }

        .has-medium-font-size {
            font-size: var(--wp--preset--font-size--medium) !important;
        }

        .has-large-font-size {
            font-size: var(--wp--preset--font-size--large) !important;
        }

        .has-x-large-font-size {
            font-size: var(--wp--preset--font-size--x-large) !important;
        }

        :where(.wp-block-post-template.is-layout-flex) {
            gap: 1.25em;
        }

        :where(.wp-block-post-template.is-layout-grid) {
            gap: 1.25em;
        }

        :where(.wp-block-columns.is-layout-flex) {
            gap: 2em;
        }

        :where(.wp-block-columns.is-layout-grid) {
            gap: 2em;
        }

        :root :where(.wp-block-pullquote) {
            font-size: 1.5em;
            line-height: 1.6;
        }
    </style>
    <link rel='stylesheet' id='contact-form-7-css' href='wp-content/plugins/contact-form-7/includes/css/styles.css?ver=5.8.7' type='text/css' media='all' />
    <link rel='stylesheet' id='wp-postratings-css' href='wp-content/plugins/wp-postratings/css/postratings-css.css?ver=1.91.1' type='text/css' media='all' />
    <link rel='stylesheet' id='hotel-lux-theme-style-css' href='wp-content/themes/hotel-lux/style.css?ver=1.0.0' type='text/css' media='screen, print' />
    <link rel='stylesheet' id='hotel-lux-style-css' href='wp-content/themes/hotel-lux/theme-framework/theme-style/css/style.css?ver=1.0.0' type='text/css' media='screen, print' />
    <style id='hotel-lux-style-inline-css' type='text/css'>
        .header_mid .header_mid_inner .logo_wrap {
            width: 200px;
        }

        .header_mid_inner .logo img.logo_retina {
            width: 100px;
        }

        .headline_color {
            background-color: rgba(50, 51, 56, 0);
        }

        .headline_aligner,
        .cmsmasters_breadcrumbs_aligner {
            min-height: 355px;
        }

        .header_top {
            height: 32px;
        }

        .header_mid {
            height: 70px;
        }

        .header_bot {
            height: 60px;
        }

        #page.cmsmasters_heading_after_header #middle,
        #page.cmsmasters_heading_under_header #middle .headline .headline_outer {
            padding-top: 70px;
        }

        #page.cmsmasters_heading_after_header.enable_header_top #middle,
        #page.cmsmasters_heading_under_header.enable_header_top #middle .headline .headline_outer {
            padding-top: 102px;
        }

        #page.cmsmasters_heading_after_header.enable_header_bottom #middle,
        #page.cmsmasters_heading_under_header.enable_header_bottom #middle .headline .headline_outer {
            padding-top: 130px;
        }

        #page.cmsmasters_heading_after_header.enable_header_top.enable_header_bottom #middle,
        #page.cmsmasters_heading_under_header.enable_header_top.enable_header_bottom #middle .headline .headline_outer {
            padding-top: 162px;
        }

        @media only screen and (max-width: 1024px) {
            .header_top,
            .header_mid,
            .header_bot {
                height: auto;
            }
            .header_mid .header_mid_inner>div {
                height: 70px;
            }
            .header_bot .header_bot_inner>div {
                height: 60px;
            }
            #page.cmsmasters_heading_after_header #middle,
            #page.cmsmasters_heading_under_header #middle .headline .headline_outer,
            #page.cmsmasters_heading_after_header.enable_header_top #middle,
            #page.cmsmasters_heading_under_header.enable_header_top #middle .headline .headline_outer,
            #page.cmsmasters_heading_after_header.enable_header_bottom #middle,
            #page.cmsmasters_heading_under_header.enable_header_bottom #middle .headline .headline_outer,
            #page.cmsmasters_heading_after_header.enable_header_top.enable_header_bottom #middle,
            #page.cmsmasters_heading_under_header.enable_header_top.enable_header_bottom #middle .headline .headline_outer {
                padding-top: 0 !important;
            }
        }

        @media only screen and (max-width: 768px) {
            .header_mid .header_mid_inner>div,
            .header_bot .header_bot_inner>div {
                height: auto;
            }
        }
    </style>
    <link rel='stylesheet' id='hotel-lux-adaptive-css' href='wp-content/themes/hotel-lux/theme-framework/theme-style/css/adaptive.css?ver=1.0.0' type='text/css' media='screen, print' />
    <link rel='stylesheet' id='hotel-lux-retina-css' href='wp-content/themes/hotel-lux/theme-framework/theme-style/css/retina.css?ver=1.0.0' type='text/css' media='screen' />
    <style id='hotel-lux-retina-inline-css' type='text/css'>
        #cmsmasters_row_36c0af8c11 .cmsmasters_row_outer_parent {
            padding-top: 0px;
        }

        #cmsmasters_row_36c0af8c11 .cmsmasters_row_outer_parent {
            padding-bottom: 0px;
        }

        #cmsmasters_row_36c0af8c11 .cmsmasters_row_inner.cmsmasters_row_fullwidth {
            padding-left: 0%;
        }

        #cmsmasters_row_36c0af8c11 .cmsmasters_row_inner.cmsmasters_row_fullwidth {
            padding-right: 0%;
        }

        #cmsmasters_row_b2b58e033d .cmsmasters_row_outer_parent {
            padding-top: 45px;
        }

        #cmsmasters_row_b2b58e033d .cmsmasters_row_outer_parent {
            padding-bottom: 65px;
        }

        #cmsmasters_fb_15f3bea864 {
            padding-top: 0px;
            padding-bottom: 0px;
            background-color: #ffffff;
        }

        #cmsmasters_fb_15f3bea864 .featured_block_inner {
            width: 59%;
            text-align: center;
            margin: 0 auto;
        }

        #cmsmasters_fb_15f3bea864 .featured_block_text {
            text-align: center;
        }

        #cmsmasters_heading_58efe09f0c {
            text-align: center;
            margin-top: 0px;
            margin-bottom: 0px;
        }

        #cmsmasters_heading_58efe09f0c .cmsmasters_heading {
            text-align: center;
        }

        #cmsmasters_heading_58efe09f0c .cmsmasters_heading,
        #cmsmasters_heading_58efe09f0c .cmsmasters_heading a {
            font-family: 'Herr Von Muellerhoff';
            font-size: 140px;
            line-height: 160px;
            font-style: normal;
            color: #dedede;
        }

        /* #cmsmasters_heading_58efe09f0c .cmsmasters_heading a:hover {} */

        /* #cmsmasters_heading_58efe09f0c .cmsmasters_heading_divider {} */

        @media (max-width: 768px) {
            #cmsmasters_heading_58efe09f0c .cmsmasters_heading,
            #cmsmasters_heading_58efe09f0c .cmsmasters_heading a {
                font-size: 100px;
                line-height: 120px;
            }
        }

        #cmsmasters_heading_2ef44b24fc {
            text-align: center;
            margin-top: -67px;
            margin-bottom: 0px;
        }

        #cmsmasters_heading_2ef44b24fc .cmsmasters_heading {
            text-align: center;
        }

        /* #cmsmasters_heading_2ef44b24fc .cmsmasters_heading,
        #cmsmasters_heading_2ef44b24fc .cmsmasters_heading a {}

        #cmsmasters_heading_2ef44b24fc .cmsmasters_heading a:hover {}

        #cmsmasters_heading_2ef44b24fc .cmsmasters_heading_divider {} */

        #cmsmasters_fb_4641bab4cc {
            padding-top: 0px;
            padding-bottom: 0px;
            background-color: #ffffff;
        }

        #cmsmasters_fb_4641bab4cc .featured_block_inner {
            width: 55%;
            text-align: left;
            margin: 0 auto;
        }

        #cmsmasters_fb_4641bab4cc .featured_block_text {
            text-align: left;
        }

        #cmsmasters_heading_76edac9a8e {
            text-align: center;
            margin-top: 0px;
            margin-bottom: 0px;
        }

        #cmsmasters_heading_76edac9a8e .cmsmasters_heading {
            text-align: center;
        }

        #cmsmasters_heading_76edac9a8e .cmsmasters_heading,
        #cmsmasters_heading_76edac9a8e .cmsmasters_heading a {
            font-size: 28px;
            line-height: 38px;
            color: #ec268f;
        }

        #cmsmasters_heading_76edac9a8e .cmsmasters_heading a:hover {
            color: #6a6a6a;
        }

        /* #cmsmasters_heading_76edac9a8e .cmsmasters_heading_divider {} */

        #cmsmasters_row_e83dd61ad8 .cmsmasters_row_outer_parent {
            padding-top: 0px;
        }

        #cmsmasters_row_e83dd61ad8 .cmsmasters_row_outer_parent {
            padding-bottom: 140px;
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_row_e83dd61ad8 .cmsmasters_row_outer_parent {
                padding-top: 0px;
            }
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_row_e83dd61ad8 .cmsmasters_row_outer_parent {
                padding-bottom: 50px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_row_e83dd61ad8 .cmsmasters_row_outer_parent {
                padding-top: 0px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_row_e83dd61ad8 .cmsmasters_row_outer_parent {
                padding-bottom: 50px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_row_e83dd61ad8 .cmsmasters_row_outer_parent {
                padding-top: 0px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_row_e83dd61ad8 .cmsmasters_row_outer_parent {
                padding-bottom: 50px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_row_e83dd61ad8 .cmsmasters_row_outer_parent {
                padding-top: 0px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_row_e83dd61ad8 .cmsmasters_row_outer_parent {
                padding-bottom: 50px;
            }
        }

        #cmsmasters_fb_655d68b096 {
            padding-top: 224px;
            padding-bottom: 224px;
            background-image: url(wp-content/uploads/2019/03/SUVs-at-Faenas.jpg);
            background-position: top right;
            background-repeat: no-repeat;
            background-attachment: scroll;
            background-size: cover;
        }

        #cmsmasters_fb_655d68b096 .featured_block_inner {
            width: 100%;
            text-align: left;
            margin: 0 auto;
        }

        #cmsmasters_fb_655d68b096 .featured_block_text {
            text-align: left;
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_fb_655d68b096 {
                padding-top: 224px;
            }
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_fb_655d68b096 {
                padding-bottom: 224px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_fb_655d68b096 {
                padding-top: 520px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_fb_655d68b096 {
                padding-bottom: 520px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_fb_655d68b096 {
                padding-top: 300px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_fb_655d68b096 {
                padding-bottom: 300px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_fb_655d68b096 {
                padding-top: 70px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_fb_655d68b096 {
                padding-bottom: 70px;
            }
        }

        #cmsmasters_column_edfa369bb4 {
            background-color: #151515;
        }

        #cmsmasters_column_edfa369bb4 .cmsmasters_column_inner {
            padding: 24px;
        }

        #cmsmasters_fb_13e7870824 {
            padding-top: 224px;
            padding-bottom: 224px;
            background-image: url(wp-content/uploads/2019/04/Bag-tags-and-waters-2.jpg);
            background-position: top center;
            background-repeat: no-repeat;
            background-attachment: scroll;
            background-size: cover;
        }

        #cmsmasters_fb_13e7870824 .featured_block_inner {
            width: 100%;
            text-align: left;
            margin: 0 auto;
        }

        #cmsmasters_fb_13e7870824 .featured_block_text {
            text-align: left;
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_fb_13e7870824 {
                padding-top: 224px;
            }
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_fb_13e7870824 {
                padding-bottom: 224px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_fb_13e7870824 {
                padding-top: 520px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_fb_13e7870824 {
                padding-bottom: 520px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_fb_13e7870824 {
                padding-top: 300px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_fb_13e7870824 {
                padding-bottom: 300px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_fb_13e7870824 {
                padding-top: 70px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_fb_13e7870824 {
                padding-bottom: 70px;
            }
        }

        #cmsmasters_row_db7e210d51 {
            background-color: #f5f5f5;
        }

        #cmsmasters_row_db7e210d51 .cmsmasters_row_outer_parent {
            padding-top: 70px;
        }

        #cmsmasters_row_db7e210d51 .cmsmasters_row_outer_parent {
            padding-bottom: 0px;
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_row_db7e210d51 .cmsmasters_row_outer_parent {
                padding-top: 30px;
            }
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_row_db7e210d51 .cmsmasters_row_outer_parent {
                padding-bottom: 0px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_row_db7e210d51 .cmsmasters_row_outer_parent {
                padding-top: 30px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_row_db7e210d51 .cmsmasters_row_outer_parent {
                padding-bottom: 0px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_row_db7e210d51 .cmsmasters_row_outer_parent {
                padding-top: 30px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_row_db7e210d51 .cmsmasters_row_outer_parent {
                padding-bottom: 0px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_row_db7e210d51 .cmsmasters_row_outer_parent {
                padding-top: 30px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_row_db7e210d51 .cmsmasters_row_outer_parent {
                padding-bottom: 0px;
            }
        }

        #cmsmasters_heading_9e73eb8fb9 {
            text-align: center;
            margin-top: 0px;
            margin-bottom: 0px;
        }

        #cmsmasters_heading_9e73eb8fb9 .cmsmasters_heading {
            text-align: center;
        }

        #cmsmasters_heading_9e73eb8fb9 .cmsmasters_heading,
        #cmsmasters_heading_9e73eb8fb9 .cmsmasters_heading a {
            font-family: 'Herr Von Muellerhoff';
            font-size: 140px;
            line-height: 170px;
            font-style: normal;
            color: #d5d5d5;
        }

        /* #cmsmasters_heading_9e73eb8fb9 .cmsmasters_heading a:hover {} */

        /* #cmsmasters_heading_9e73eb8fb9 .cmsmasters_heading_divider {} */

        @media (max-width: 440px) {
            #cmsmasters_heading_9e73eb8fb9 .cmsmasters_heading,
            #cmsmasters_heading_9e73eb8fb9 .cmsmasters_heading a {
                font-size: 104px;
                line-height: 140px;
            }
        }

        #cmsmasters_heading_215a0c5d1c {
            text-align: center;
            margin-top: -75px;
            margin-bottom: 20px;
        }

        #cmsmasters_heading_215a0c5d1c .cmsmasters_heading {
            text-align: center;
        }

        #cmsmasters_heading_215a0c5d1c .cmsmasters_heading,
        #cmsmasters_heading_215a0c5d1c .cmsmasters_heading a {
            font-size: 60px;
            line-height: 60px;
        }

        /* #cmsmasters_heading_215a0c5d1c .cmsmasters_heading a:hover {} */

        /* #cmsmasters_heading_215a0c5d1c .cmsmasters_heading_divider {} */

        @media (max-width: 560px) {
            #cmsmasters_heading_215a0c5d1c .cmsmasters_heading,
            #cmsmasters_heading_215a0c5d1c .cmsmasters_heading a {
                font-size: 40px;
                line-height: 55px;
            }
        }

        #cmsmasters_row_d4b47c0a9c {
            background-color: #f5f5f5;
        }

        #cmsmasters_row_d4b47c0a9c .cmsmasters_row_outer_parent {
            padding-top: 35px;
        }

        #cmsmasters_row_d4b47c0a9c .cmsmasters_row_outer_parent {
            padding-bottom: 105px;
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_row_d4b47c0a9c .cmsmasters_row_outer_parent {
                padding-top: 35px;
            }
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_row_d4b47c0a9c .cmsmasters_row_outer_parent {
                padding-bottom: 50px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_row_d4b47c0a9c .cmsmasters_row_outer_parent {
                padding-top: 35px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_row_d4b47c0a9c .cmsmasters_row_outer_parent {
                padding-bottom: 50px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_row_d4b47c0a9c .cmsmasters_row_outer_parent {
                padding-top: 35px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_row_d4b47c0a9c .cmsmasters_row_outer_parent {
                padding-bottom: 50px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_row_d4b47c0a9c .cmsmasters_row_outer_parent {
                padding-top: 35px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_row_d4b47c0a9c .cmsmasters_row_outer_parent {
                padding-bottom: 50px;
            }
        }

        #cmsmasters_row_2c04ad4c2f .cmsmasters_row_outer_parent {
            padding-top: 70px;
        }

        #cmsmasters_row_2c04ad4c2f .cmsmasters_row_outer_parent {
            padding-bottom: 70px;
        }

        #cmsmasters_heading_5a311dbe14 {
            text-align: center;
            margin-top: 20px;
            margin-bottom: 0px;
        }

        #cmsmasters_heading_5a311dbe14 .cmsmasters_heading {
            text-align: center;
        }

        #cmsmasters_heading_5a311dbe14 .cmsmasters_heading,
        #cmsmasters_heading_5a311dbe14 .cmsmasters_heading a {
            font-size: 60px;
            line-height: 60px;
        }

        /* #cmsmasters_heading_5a311dbe14 .cmsmasters_heading a:hover {} */

        /* #cmsmasters_heading_5a311dbe14 .cmsmasters_heading_divider {} */

        #cmsmasters_row_a2bc52c513 .cmsmasters_row_outer_parent {
            padding-top: 0px;
        }

        #cmsmasters_row_a2bc52c513 .cmsmasters_row_outer_parent {
            padding-bottom: 85px;
        }

        #cmsmasters_row_a2bc52c513 .cmsmasters_row_inner.cmsmasters_row_fullwidth {
            padding-left: 3%;
        }

        #cmsmasters_row_a2bc52c513 .cmsmasters_row_inner.cmsmasters_row_fullwidth {
            padding-right: 3%;
        }

        #cmsmasters_fb_beab08692b {
            padding-top: 255px;
            padding-bottom: 275px;
            background-image: url(wp-content/uploads/2019/03/MKS-private-airport.jpg);
            background-position: top center;
            background-repeat: no-repeat;
            background-attachment: scroll;
            background-size: cover;
        }

        #cmsmasters_fb_beab08692b .featured_block_inner {
            width: 100%;
            text-align: center;
            margin: 0 auto;
            background-color: rgba(0, 0, 0, 0.65);
        }

        #cmsmasters_fb_beab08692b .featured_block_text {
            text-align: center;
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_fb_beab08692b {
                padding-top: 255px;
            }
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_fb_beab08692b {
                padding-bottom: 255px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_fb_beab08692b {
                padding-top: 200px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_fb_beab08692b {
                padding-bottom: 200px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_fb_beab08692b {
                padding-top: 200px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_fb_beab08692b {
                padding-bottom: 200px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_fb_beab08692b {
                padding-top: 200px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_fb_beab08692b {
                padding-bottom: 200px;
            }
        }

        #cmsmasters_heading_068d3a19d5 {
            text-align: center;
            margin-top: 0px;
            margin-bottom: 15pxpx;
        }

        #cmsmasters_heading_068d3a19d5 .cmsmasters_heading {
            text-align: center;
        }

        #cmsmasters_heading_068d3a19d5 .cmsmasters_heading,
        #cmsmasters_heading_068d3a19d5 .cmsmasters_heading a {
            color: #ffffff;
        }

        #cmsmasters_heading_068d3a19d5 .cmsmasters_heading a:hover {
            color: rgba(255, 255, 255, 1);
        }

        /* #cmsmasters_heading_068d3a19d5 .cmsmasters_heading_divider {} */

        @media (max-width: 1420px) {
            #cmsmasters_heading_068d3a19d5 .cmsmasters_heading,
            #cmsmasters_heading_068d3a19d5 .cmsmasters_heading a {
                font-size: 24px;
                line-height: 38px;
            }
        }

        #cmsmasters_fb_065f090850 {
            padding-top: 255px;
            padding-bottom: 275px;
            background-image: url(wp-content/uploads/2019/03/Fleet-at-the-Mandarin-Oriental.jpg);
            background-position: top center;
            background-repeat: no-repeat;
            background-attachment: scroll;
            background-size: cover;
        }

        #cmsmasters_fb_065f090850 .featured_block_inner {
            width: 100%;
            text-align: center;
            margin: 0 auto;
            background-color: rgba(0, 0, 0, 0.65);
        }

        #cmsmasters_fb_065f090850 .featured_block_text {
            text-align: center;
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_fb_065f090850 {
                padding-top: 255px;
            }
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_fb_065f090850 {
                padding-bottom: 255px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_fb_065f090850 {
                padding-top: 200px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_fb_065f090850 {
                padding-bottom: 200px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_fb_065f090850 {
                padding-top: 200px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_fb_065f090850 {
                padding-bottom: 200px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_fb_065f090850 {
                padding-top: 200px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_fb_065f090850 {
                padding-bottom: 200px;
            }
        }

        #cmsmasters_heading_01fe920a6e {
            text-align: center;
            margin-top: 0px;
            margin-bottom: 0px;
        }

        #cmsmasters_heading_01fe920a6e .cmsmasters_heading {
            text-align: center;
        }

        #cmsmasters_heading_01fe920a6e .cmsmasters_heading,
        #cmsmasters_heading_01fe920a6e .cmsmasters_heading a {
            color: #ffffff;
        }

        #cmsmasters_heading_01fe920a6e .cmsmasters_heading a:hover {
            color: rgba(255, 255, 255, 0.7);
        }

        /* #cmsmasters_heading_01fe920a6e .cmsmasters_heading_divider {} */

        @media (max-width: 1420px) {
            #cmsmasters_heading_01fe920a6e .cmsmasters_heading,
            #cmsmasters_heading_01fe920a6e .cmsmasters_heading a {
                font-size: 24px;
                line-height: 38px;
            }
        }

        #cmsmasters_fb_f69184e464 {
            padding-top: 255px;
            padding-bottom: 275px;
            background-image: url(wp-content/uploads/2019/03/Driver-opening-door.jpg);
            background-position: top center;
            background-repeat: no-repeat;
            background-attachment: scroll;
            background-size: cover;
        }

        #cmsmasters_fb_f69184e464 .featured_block_inner {
            width: 100%;
            text-align: center;
            margin: 0 auto;
            background-color: rgba(0, 0, 0, 0.65);
        }

        #cmsmasters_fb_f69184e464 .featured_block_text {
            text-align: center;
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_fb_f69184e464 {
                padding-top: 255px;
            }
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_fb_f69184e464 {
                padding-bottom: 255px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_fb_f69184e464 {
                padding-top: 200px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_fb_f69184e464 {
                padding-bottom: 200px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_fb_f69184e464 {
                padding-top: 200px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_fb_f69184e464 {
                padding-bottom: 200px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_fb_f69184e464 {
                padding-top: 200px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_fb_f69184e464 {
                padding-bottom: 200px;
            }
        }

        #cmsmasters_heading_56bff8969c {
            text-align: center;
            margin-top: 0px;
            margin-bottom: 0px;
        }

        #cmsmasters_heading_56bff8969c .cmsmasters_heading {
            text-align: center;
        }

        #cmsmasters_heading_56bff8969c .cmsmasters_heading,
        #cmsmasters_heading_56bff8969c .cmsmasters_heading a {
            color: #ffffff;
        }

        #cmsmasters_heading_56bff8969c .cmsmasters_heading a:hover {
            color: rgba(255, 255, 255, 0.7);
        }

        /* #cmsmasters_heading_56bff8969c .cmsmasters_heading_divider {} */

        @media (max-width: 1420px) {
            #cmsmasters_heading_56bff8969c .cmsmasters_heading,
            #cmsmasters_heading_56bff8969c .cmsmasters_heading a {
                font-size: 24px;
                line-height: 38px;
            }
        }

        #cmsmasters_fb_81112e6ed4 {
            padding-top: 255px;
            padding-bottom: 275px;
            background-image: url(wp-content/uploads/2019/03/37-pax-2.jpg);
            background-position: top center;
            background-repeat: no-repeat;
            background-attachment: scroll;
            background-size: cover;
        }

        #cmsmasters_fb_81112e6ed4 .featured_block_inner {
            width: 100%;
            text-align: center;
            margin: 0 auto;
            background-color: rgba(0, 0, 0, 0.65);
        }

        #cmsmasters_fb_81112e6ed4 .featured_block_text {
            text-align: center;
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_fb_81112e6ed4 {
                padding-top: 255px;
            }
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_fb_81112e6ed4 {
                padding-bottom: 255px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_fb_81112e6ed4 {
                padding-top: 200px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_fb_81112e6ed4 {
                padding-bottom: 200px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_fb_81112e6ed4 {
                padding-top: 200px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_fb_81112e6ed4 {
                padding-bottom: 200px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_fb_81112e6ed4 {
                padding-top: 200px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_fb_81112e6ed4 {
                padding-bottom: 200px;
            }
        }

        #cmsmasters_heading_f80179f98f {
            text-align: center;
            margin-top: 0px;
            margin-bottom: 0px;
        }

        #cmsmasters_heading_f80179f98f .cmsmasters_heading {
            text-align: center;
        }

        #cmsmasters_heading_f80179f98f .cmsmasters_heading,
        #cmsmasters_heading_f80179f98f .cmsmasters_heading a {
            color: #ffffff;
        }

        #cmsmasters_heading_f80179f98f .cmsmasters_heading a:hover {
            color: rgba(255, 255, 255, 0.7);
        }

        /* #cmsmasters_heading_f80179f98f .cmsmasters_heading_divider {} */

        @media (max-width: 1420px) {
            #cmsmasters_heading_f80179f98f .cmsmasters_heading,
            #cmsmasters_heading_f80179f98f .cmsmasters_heading a {
                font-size: 24px;
                line-height: 38px;
            }
        }

        #cmsmasters_row_8yyu8bg7pq {
            background-color: #f5f5f5;
        }

        #cmsmasters_row_8yyu8bg7pq .cmsmasters_row_outer_parent {
            padding-top: 70px;
        }

        #cmsmasters_row_8yyu8bg7pq .cmsmasters_row_outer_parent {
            padding-bottom: 0px;
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_row_8yyu8bg7pq .cmsmasters_row_outer_parent {
                padding-top: 30px;
            }
        }

        @media only screen and (max-width: 1024px) {
            #cmsmasters_row_8yyu8bg7pq .cmsmasters_row_outer_parent {
                padding-bottom: 0px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_row_8yyu8bg7pq .cmsmasters_row_outer_parent {
                padding-top: 30px;
            }
        }

        @media only screen and (max-width: 768px) {
            #cmsmasters_row_8yyu8bg7pq .cmsmasters_row_outer_parent {
                padding-bottom: 0px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_row_8yyu8bg7pq .cmsmasters_row_outer_parent {
                padding-top: 30px;
            }
        }

        @media only screen and (max-width: 540px) {
            #cmsmasters_row_8yyu8bg7pq .cmsmasters_row_outer_parent {
                padding-bottom: 0px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_row_8yyu8bg7pq .cmsmasters_row_outer_parent {
                padding-top: 30px;
            }
        }

        @media only screen and (max-width: 320px) {
            #cmsmasters_row_8yyu8bg7pq .cmsmasters_row_outer_parent {
                padding-bottom: 0px;
            }
        }

        #cmsmasters_heading_2osh3s11er {
            text-align: center;
            margin-top: 0px;
            margin-bottom: 0px;
        }

        #cmsmasters_heading_2osh3s11er .cmsmasters_heading {
            text-align: center;
        }

        #cmsmasters_heading_2osh3s11er .cmsmasters_heading,
        #cmsmasters_heading_2osh3s11er .cmsmasters_heading a {
            font-family: 'Herr Von Muellerhoff';
            font-size: 140px;
            line-height: 170px;
            font-style: normal;
            color: #d5d5d5;
        }

        /* #cmsmasters_heading_2osh3s11er .cmsmasters_heading a:hover {} */

        /* #cmsmasters_heading_2osh3s11er .cmsmasters_heading_divider {} */

        @media (max-width: 440px) {
            #cmsmasters_heading_2osh3s11er .cmsmasters_heading,
            #cmsmasters_heading_2osh3s11er .cmsmasters_heading a {
                font-size: 110px;
                line-height: 140px;
            }
        }

        #cmsmasters_heading_409gyevr3d {
            text-align: center;
            margin-top: -75px;
            margin-bottom: 20px;
        }

        #cmsmasters_heading_409gyevr3d .cmsmasters_heading {
            text-align: center;
        }

        #cmsmasters_heading_409gyevr3d .cmsmasters_heading,
        #cmsmasters_heading_409gyevr3d .cmsmasters_heading a {
            font-size: 60px;
            line-height: 60px;
        }

        /* #cmsmasters_heading_409gyevr3d .cmsmasters_heading a:hover {} */

        /* #cmsmasters_heading_409gyevr3d .cmsmasters_heading_divider {} */

        @media (max-width: 560px) {
            #cmsmasters_heading_409gyevr3d .cmsmasters_heading,
            #cmsmasters_heading_409gyevr3d .cmsmasters_heading a {
                font-size: 48px;
                line-height: 55px;
            }
        }

        @media (max-width: 472px) {
            #cmsmasters_heading_409gyevr3d .cmsmasters_heading,
            #cmsmasters_heading_409gyevr3d .cmsmasters_heading a {
                font-size: 35px;
                line-height: 55px;
            }
        }

        #cmsmasters_heading_fyystc44b {
            text-align: center;
            margin-top: 0px;
            margin-bottom: 20px;
        }

        #cmsmasters_heading_fyystc44b .cmsmasters_heading {
            text-align: center;
        }

        /* #cmsmasters_heading_fyystc44b .cmsmasters_heading,
        #cmsmasters_heading_fyystc44b .cmsmasters_heading a {}

        #cmsmasters_heading_fyystc44b .cmsmasters_heading a:hover {}

        #cmsmasters_heading_fyystc44b .cmsmasters_heading_divider {} */

        #cmsmasters_divider_svjb77c1er {
            border-bottom-width: 1px;
            border-bottom-style: solid;
            margin-top: 50px;
            margin-bottom: 50px;
        }

        #cmsmasters_row_f94d60a6be .cmsmasters_row_outer_parent {
            padding-top: 50px;
        }

        #cmsmasters_row_f94d60a6be .cmsmasters_row_outer_parent {
            padding-bottom: 20px;
        }

        #cmsmasters_heading_32649b73d6 {
            text-align: center;
            margin-top: 0px;
            margin-bottom: 0px;
        }

        #cmsmasters_heading_32649b73d6 .cmsmasters_heading {
            text-align: center;
        }

        #cmsmasters_heading_32649b73d6 .cmsmasters_heading,
        #cmsmasters_heading_32649b73d6 .cmsmasters_heading a {
            font-family: 'Herr Von Muellerhoff';
            font-size: 140px;
            line-height: 160px;
            font-style: normal;
            color: #dedede;
        }

        /* #cmsmasters_heading_32649b73d6 .cmsmasters_heading a:hover {} */

        /* #cmsmasters_heading_32649b73d6 .cmsmasters_heading_divider {} */

        #cmsmasters_heading_f80b1db343 {
            text-align: center;
            margin-top: -80px;
            margin-bottom: 65px;
        }

        #cmsmasters_heading_f80b1db343 .cmsmasters_heading {
            text-align: center;
        }

        #cmsmasters_heading_f80b1db343 .cmsmasters_heading,
        #cmsmasters_heading_f80b1db343 .cmsmasters_heading a {
            font-size: 60px;
            line-height: 60px;
        }

        /* #cmsmasters_heading_f80b1db343 .cmsmasters_heading a:hover {} */

        /* #cmsmasters_heading_f80b1db343 .cmsmasters_heading_divider {} */

        @media (max-width: 768px) {
            #cmsmasters_heading_f80b1db343 .cmsmasters_heading,
            #cmsmasters_heading_f80b1db343 .cmsmasters_heading a {
                font-size: 40px;
                line-height: 40px;
            }
        }

        #cmsmasters_row_cd8f732d2e .cmsmasters_row_outer_parent {
            padding-top: 10px;
        }

        #cmsmasters_row_cd8f732d2e .cmsmasters_row_outer_parent {
            padding-bottom: 10px;
        }

        #cmsmasters_clients_f804d83bae .cmsmasters_clients_item {
            height: 120px;
            line-height: 120px;
        }

        #cmsmasters_clients_f804d83bae .cmsmasters_clients_item a {
            line-height: 120px;
        }

        #cmsmasters_row_ad681e1bc4 {
            background-image: url(wp-content/uploads/2019/03/Lincoln-and-BPL-logo-.jpg);
            background-position: bottom left;
            background-repeat: no-repeat;
            background-attachment: scroll;
            background-size: cover;
        }

        #cmsmasters_row_ad681e1bc4 .cmsmasters_row_outer_parent {
            padding-top: 90px;
        }

        #cmsmasters_row_ad681e1bc4 .cmsmasters_row_outer_parent {
            padding-bottom: 95px;
        }

        #cmsmasters_fb_d923f31cb2 {
            padding-top: 0px;
            padding-bottom: 0px;
            background-color: rgba(255, 255, 255, 0);
        }

        #cmsmasters_fb_d923f31cb2 .featured_block_inner {
            width: 71%;
            padding: 0 0 0 0;
            text-align: left;
            float: left;
            background-color: rgba(255, 255, 255, 0);
        }

        #cmsmasters_fb_d923f31cb2 .featured_block_text {
            text-align: left;
        }

        #cmsmasters_heading_d17e1557e1 {
            text-align: left;
            margin-top: 0px;
            margin-bottom: 0px;
        }

        #cmsmasters_heading_d17e1557e1 .cmsmasters_heading {
            text-align: left;
        }

        #cmsmasters_heading_d17e1557e1 .cmsmasters_heading,
        #cmsmasters_heading_d17e1557e1 .cmsmasters_heading a {
            font-family: 'Herr Von Muellerhoff';
            font-size: 140px;
            line-height: 160px;
            font-style: normal;
            color: rgba(192, 196, 209, 0.4);
        }

        /* #cmsmasters_heading_d17e1557e1 .cmsmasters_heading a:hover {} */

        /* #cmsmasters_heading_d17e1557e1 .cmsmasters_heading_divider {} */

        #cmsmasters_heading_e5347e731b {
            text-align: left;
            margin-top: -72px;
            margin-bottom: 20px;
        }

        #cmsmasters_heading_e5347e731b .cmsmasters_heading {
            text-align: left;
        }

        #cmsmasters_heading_e5347e731b .cmsmasters_heading,
        #cmsmasters_heading_e5347e731b .cmsmasters_heading a {
            font-size: 50px;
            line-height: 55px;
            color: #ffffff;
        }

        /* #cmsmasters_heading_e5347e731b .cmsmasters_heading a:hover {} */

        /* #cmsmasters_heading_e5347e731b .cmsmasters_heading_divider {} */

        @media (max-width: 450px) {
            #cmsmasters_heading_e5347e731b .cmsmasters_heading,
            #cmsmasters_heading_e5347e731b .cmsmasters_heading a {
                font-size: 42px;
                line-height: 48px;
            }
        }

        #cmsmasters_heading_f4e1aa1edb {
            text-align: left;
            margin-top: 0px;
            margin-bottom: 0px;
        }

        #cmsmasters_heading_f4e1aa1edb .cmsmasters_heading {
            text-align: left;
        }

        #cmsmasters_heading_f4e1aa1edb .cmsmasters_heading,
        #cmsmasters_heading_f4e1aa1edb .cmsmasters_heading a {
            font-size: 28px;
            line-height: 38px;
            color: #ec268f;
        }

        #cmsmasters_heading_f4e1aa1edb .cmsmasters_heading a:hover {
            color: #ffffff;
        }

        /* #cmsmasters_heading_f4e1aa1edb .cmsmasters_heading_divider {} */
    </style>
    <link rel='stylesheet' id='hotel-lux-icons-css' href='wp-content/themes/hotel-lux/css/fontello.css?ver=1.0.0' type='text/css' media='screen' />
    <link rel='stylesheet' id='hotel-lux-icons-custom-css' href='wp-content/themes/hotel-lux/theme-vars/theme-style/css/fontello-custom.css?ver=1.0.0' type='text/css' media='screen' />
    <link rel='stylesheet' id='animate-css' href='wp-content/themes/hotel-lux/css/animate.css?ver=1.0.0' type='text/css' media='screen' />
    <link rel='stylesheet' id='ilightbox-css' href='wp-content/themes/hotel-lux/css/ilightbox.css?ver=2.2.0' type='text/css' media='screen' />
    <link rel='stylesheet' id='ilightbox-skin-dark-css' href='wp-content/themes/hotel-lux/css/ilightbox-skins/dark-skin.css?ver=2.2.0' type='text/css' media='screen' />
    <link rel='stylesheet' id='hotel-lux-fonts-schemes-css' href='wp-content/uploads/cmsmasters_styles/hotel-lux.css?ver=1.0.0' type='text/css' media='screen' />
    <link rel='stylesheet' id='google-fonts-css' href='//fonts.googleapis.com/css?family=Dosis%3A300%2C400%2C500%2C700%7CCormorant%3A400%2C400i&#038;ver=6.8.3' type='text/css' media='all' />
    <link rel='stylesheet' id='hotel-lux-gutenberg-frontend-style-css' href='wp-content/themes/hotel-lux/gutenberg/cmsmasters-framework/theme-style/css/frontend-style.css?ver=1.0.0' type='text/css' media='screen' />
    <link rel='stylesheet' id='hotel-lux-tribe-events-v2-style-css' href='wp-content/themes/hotel-lux/tribe-events/cmsmasters-framework/theme-style/css/plugin-v2-style.css?ver=1.0.0' type='text/css' media='screen' />
    <link rel='stylesheet' id='theme-cmsmasters-rating-style-css' href='wp-content/themes/hotel-lux/cmsmasters-wp-postratings/cmsmasters-framework/theme-style/css/plugin-style.css?ver=1.0.0' type='text/css' media='screen' />
    <link rel='stylesheet' id='newsletter-css' href='wp-content/plugins/newsletter/style.css?ver=8.1.1' type='text/css' media='all' />
    <link rel='stylesheet' id='font-awesome-official-css' href='https://use.fontawesome.com/releases/v6.5.1/css/all.css' type='text/css' media='all' integrity="sha384-t1nt8BQoYMLFN5p42tRAtuAAFQaCQODekUVeKKZrEnEyp4H2R0RHFz0KWpmj7i8g" crossorigin="anonymous"
    />
    <link rel='stylesheet' id='hotel-lux-child-style-css' href='wp-content/themes/hotel-lux-child/style.css?ver=1.0.0' type='text/css' media='screen, print' />
    <link rel='stylesheet' id='all-in-one-video-gallery-public-css' href='wp-content/plugins/all-in-one-video-gallery/public/assets/css/public.min.css?ver=3.6.0' type='text/css' media='all' />
    <link rel='stylesheet' id='all-in-one-video-gallery-player-css' href='wp-content/plugins/all-in-one-video-gallery/public/assets/css/videojs.min.css?ver=3.6.0' type='text/css' media='all' />
    <link rel='stylesheet' id='cf7cf-style-css' href='wp-content/plugins/cf7-conditional-fields/style.css?ver=2.4.6' type='text/css' media='all' />
    <link rel='stylesheet' id='font-awesome-official-v4shim-css' href='https://use.fontawesome.com/releases/v6.5.1/css/v4-shims.css' type='text/css' media='all' integrity="sha384-5Jfdy0XO8+vjCRofsSnGmxGSYjLfsjjTOABKxVr8BkfvlaAm14bIJc7Jcjfq/xQI" crossorigin="anonymous"
    />
    <script type="text/javascript" src="wp-includes/js/jquery/jquery.min.js?ver=3.7.1" id="jquery-core-js"></script>
    <script type="text/javascript" src="wp-includes/js/jquery/jquery-migrate.min.js?ver=3.4.1" id="jquery-migrate-js"></script>
    <script type="text/javascript" id="layerslider-utils-js-extra">
        /* <![CDATA[ */
        var LS_Meta = {
            "v": "7.2.1",
            "fixGSAP": "1"
        };
        /* ]]> */
    </script>
    <script type="text/javascript" src="wp-content/plugins/LayerSlider/assets/static/layerslider/js/layerslider.utils.js?ver=7.2.1" id="layerslider-utils-js"></script>
    <script type="text/javascript" src="wp-content/plugins/LayerSlider/assets/static/layerslider/js/layerslider.kreaturamedia.jquery.js?ver=7.2.1" id="layerslider-js"></script>
    <script type="text/javascript" src="wp-content/plugins/LayerSlider/assets/static/layerslider/js/layerslider.transitions.js?ver=7.2.1" id="layerslider-transitions-js"></script>
    <script type="text/javascript" src="wp-content/themes/hotel-lux/js/debounced-resize.min.js?ver=1.0.0" id="debounced-resize-js"></script>
    <script type="text/javascript" src="wp-content/themes/hotel-lux/js/modernizr.min.js?ver=1.0.0" id="modernizr-js"></script>
    <script type="text/javascript" src="wp-content/themes/hotel-lux/js/respond.min.js?ver=1.0.0" id="respond-js"></script>
    <script type="text/javascript" src="wp-content/themes/hotel-lux/js/jquery.iLightBox.min.js?ver=2.2.0" id="iLightBox-js"></script>
    <script type="text/javascript" id="all-in-one-video-gallery-public-js-extra">
        /* <![CDATA[ */
        var aiovg_public = {
            "plugin_url": "https:\/\/blackpearllimousine.com\/wp-content\/plugins\/all-in-one-video-gallery\/",
            "ajax_url": "https:\/\/blackpearllimousine.com\/wp-admin\/admin-ajax.php",
            "ajax_nonce": "443ba6dee2",
            "scroll_to_top_offset": "20",
            "i18n": {
                "no_tags_found": "No tags found."
            }
        };
        /* ]]> */
    </script>
    <script type="text/javascript" src="wp-content/plugins/all-in-one-video-gallery/public/assets/js/public.min.js?ver=3.6.0" id="all-in-one-video-gallery-public-js"></script>
    <meta name="generator" content="Powered by LayerSlider 7.2.1 - Multi-Purpose, Responsive, Parallax, Mobile-Friendly Slider Plugin for WordPress." />
    <!-- LayerSlider updates and docs at: https://layerslider.com -->
    <link rel="https://api.w.org/" href="wp-json/" />
    <link rel="alternate" title="JSON" type="application/json" href="wp-json/wp/v2/pages/7366" />
    <link rel="EditURI" type="application/rsd+xml" title="RSD" href="xmlrpc.php?rsd" />
    <meta name="generator" content="WordPress 6.8.3" />
    <link rel='shortlink' href='' />
    <link rel="alternate" title="oEmbed (JSON)" type="application/json+oembed" href="wp-json/oembed/1.0/embed?url=https%3A%2F%2Fblackpearllimousine.com%2F" />
    <link rel="alternate" title="oEmbed (XML)" type="text/xml+oembed" href="wp-json/oembed/1.0/embed?url=https%3A%2F%2Fblackpearllimousine.com%2F&#038;format=xml" />
    <meta name="tec-api-version" content="v1">
    <meta name="tec-api-origin" content="https://blackpearllimousine.com">
    <link rel="alternate" href="wp-json/tribe/events/v1/" />
    <meta name="generator" content="Powered by Slider Revolution 6.5.23 - responsive, Mobile-Friendly Slider Plugin for WordPress with comfortable drag and drop interface." />
    <link rel="icon" href="wp-content/uploads/2019/04/favicon.ico" sizes="32x32" />
    <link rel="icon" href="wp-content/uploads/2019/04/favicon.ico" sizes="192x192" />
    <link rel="apple-touch-icon" href="wp-content/uploads/2019/04/favicon.ico" />
    <meta name="msapplication-TileImage" content="wp-content/uploads/2019/04/favicon.ico" />
    <script>
        function setREVStartSize(e) {
            //window.requestAnimationFrame(function() {
            window.RSIW = window.RSIW === undefined ? window.innerWidth : window.RSIW;
            window.RSIH = window.RSIH === undefined ? window.innerHeight : window.RSIH;
            try {
                var pw = document.getElementById(e.c).parentNode.offsetWidth,
                    newh;
                pw = pw === 0 || isNaN(pw) || (e.l == "fullwidth" || e.layout == "fullwidth") ? window.RSIW : pw;
                e.tabw = e.tabw === undefined ? 0 : parseInt(e.tabw);
                e.thumbw = e.thumbw === undefined ? 0 : parseInt(e.thumbw);
                e.tabh = e.tabh === undefined ? 0 : parseInt(e.tabh);
                e.thumbh = e.thumbh === undefined ? 0 : parseInt(e.thumbh);
                e.tabhide = e.tabhide === undefined ? 0 : parseInt(e.tabhide);
                e.thumbhide = e.thumbhide === undefined ? 0 : parseInt(e.thumbhide);
                e.mh = e.mh === undefined || e.mh == "" || e.mh === "auto" ? 0 : parseInt(e.mh, 0);
                if (e.layout === "fullscreen" || e.l === "fullscreen")
                    newh = Math.max(e.mh, window.RSIH);
                else {
                    e.gw = Array.isArray(e.gw) ? e.gw : [e.gw];
                    for (var i in e.rl)
                        if (e.gw[i] === undefined || e.gw[i] === 0) e.gw[i] = e.gw[i - 1];
                    e.gh = e.el === undefined || e.el === "" || (Array.isArray(e.el) && e.el.length == 0) ? e.gh : e.el;
                    e.gh = Array.isArray(e.gh) ? e.gh : [e.gh];
                    for (var i in e.rl)
                        if (e.gh[i] === undefined || e.gh[i] === 0) e.gh[i] = e.gh[i - 1];

                    var nl = new Array(e.rl.length),
                        ix = 0,
                        sl;
                    e.tabw = e.tabhide >= pw ? 0 : e.tabw;
                    e.thumbw = e.thumbhide >= pw ? 0 : e.thumbw;
                    e.tabh = e.tabhide >= pw ? 0 : e.tabh;
                    e.thumbh = e.thumbhide >= pw ? 0 : e.thumbh;
                    for (var i in e.rl) nl[i] = e.rl[i] < window.RSIW ? 0 : e.rl[i];
                    sl = nl[0];
                    for (var i in nl)
                        if (sl > nl[i] && nl[i] > 0) {
                            sl = nl[i];
                            ix = i;
                        }
                    var m = pw > (e.gw[ix] + e.tabw + e.thumbw) ? 1 : (pw - (e.tabw + e.thumbw)) / (e.gw[ix]);
                    newh = (e.gh[ix] * m) + (e.tabh + e.thumbh);
                }
                var el = document.getElementById(e.c);
                if (el !== null && el) el.style.height = newh + "px";
                el = document.getElementById(e.c + "_wrapper");
                if (el !== null && el) {
                    el.style.height = newh + "px";
                    el.style.display = "block";
                }
            } catch (e) {
                console.log("Failure at Presize of Slider:" + e)
            }
            //});
        };
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #0b0c0f;
            background: #f8f9fa;
            min-height: 100vh;
        }

        .invoice-container {
            max-width: 1400px;
            margin: 0 auto;
            padding-top: 80px;
            background: white;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            min-height: 100vh;
        }

        /* Header Section */
        .invoice-header {
            background: linear-gradient(135deg, #0b0c0f 0%, #2c3e50 100%);
            color: white;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .invoice-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(236,38,143,0.1)"/><circle cx="80" cy="40" r="1.5" fill="rgba(236,38,143,0.1)"/><circle cx="40" cy="80" r="1" fill="rgba(236,38,143,0.1)"/><circle cx="90" cy="10" r="2" fill="rgba(236,38,143,0.1)"/></svg>');
            opacity: 0.3;
        }

        .invoice-header-content {
            position: relative;
            z-index: 2;
        }

        .company-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .company-logo {
            font-family: 'Herr Von Muellerhoff', cursive;
            font-size: 3.5em;
            color: #ec268f;
            font-weight: bold;
        }

        .invoice-details {
            text-align: right;
        }

        .invoice-number {
            font-size: 1.8em;
            font-weight: 700;
            color: #ec268f;
            margin-bottom: 5px;
        }

        .invoice-date {
            font-size: 1.1em;
            color: rgba(255,255,255,0.8);
        }

        .invoice-title {
            text-align: center;
            border-top: 2px solid rgba(236,38,143,0.3);
            padding-top: 20px;
            margin-bottom: 10px;
        }

        .invoice-title h1 {
            font-size: 2.5em;
            font-weight: 300;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .invoice-subtitle {
            text-align: center;
            font-size: 1.1em;
            color: rgba(255,255,255,0.7);
            font-style: italic;
        }

        /* Content Sections */
        .invoice-content {
            padding: 40px;
        }

        .section {
            margin-bottom: 40px;
            background: white;
            border-radius: 0;
            overflow: hidden;
        }

        .section-header {
            background: #0b0c0f;
            color: white;
            padding: 20px 30px;
            font-size: 1.3em;
            font-weight: 600;
            border-bottom: 3px solid #ec268f;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .section-content {
            padding: 30px;
            border: 1px solid #e9ecef;
            border-top: none;
        }

        /* Customer Information */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .info-card {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            border-left: 4px solid #ec268f;
        }

        .info-card h3 {
            color: #0b0c0f;
            margin-bottom: 20px;
            font-size: 1.2em;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding: 8px 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .info-label {
            font-weight: 600;
            color: #495057;
        }

        .info-value {
            color: #0b0c0f;
            font-weight: 500;
        }

        /* Service Summary */
        .summary-section {
            background: #f8f9fa;
            border: 2px solid #ec268f;
            border-radius: 8px;
            overflow: hidden;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 0;
        }

        .summary-item {
            padding: 25px;
            text-align: center;
            border-right: 1px solid rgba(236,38,143,0.2);
        }

        .summary-item:last-child {
            border-right: none;
        }

        .summary-label {
            font-size: 0.9em;
            color: #6c757d;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .summary-value {
            font-size: 1.4em;
            font-weight: 700;
            color: #0b0c0f;
        }

        .summary-value.total {
            color: #ec268f;
            font-size: 1.8em;
        }

        /* Payment Section */
        .payment-form {
            background: #fff5f5;
            border: 1px solid rgba(236,38,143,0.2);
            border-radius: 8px;
            padding: 30px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #0b0c0f;
            font-size: 0.95em;
        }

        .form-group input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s ease;
            background: white;
        }

        .form-group input:focus {
            outline: none;
            border-color: #ec268f;
            box-shadow: 0 0 8px rgba(236,38,143,0.3);
        }

        .card-input {
            font-family: 'Courier New', monospace;
            letter-spacing: 1px;
        }

        /* Signature Section */
        .signature-section {
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
        }

        .signature-pad {
            border: 2px solid #ec268f;
            border-radius: 8px;
            width: 100%;
            height: 180px;
            background: white;
            cursor: crosshair;
            margin-bottom: 20px;
        }

        .signature-controls {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-bottom: 20px;
        }

        /* Terms Section */
        .terms-section {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 30px;
        }

        .terms-text {
            font-size: 0.9em;
            color: #495057;
            line-height: 1.7;
            max-height: 200px;
            overflow-y: auto;
            padding: 20px;
            background: white;
            border-radius: 6px;
            border: 1px solid #e9ecef;
        }

        .terms-text p {
            margin-bottom: 15px;
        }

        .terms-text p:last-child {
            margin-bottom: 0;
        }

        .checkbox-group {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin: 25px 0;
            padding: 20px;
            background: white;
            border-radius: 6px;
            border: 1px solid #e9ecef;
        }

        .checkbox-group input[type="checkbox"] {
            margin-top: 6px;
            transform: scale(1.2);
        }

        .checkbox-group label {
            font-weight: 600;
            color: #0b0c0f;
            line-height: 1.5;
        }

        /* Buttons */
        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            /* font-weight: 600; */
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary {
            background: #ec268f;
            color: white;
        }

        .btn-primary:hover {
            background: #d61c7e;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(236,38,143,0.3);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .action-buttons {
            text-align: center;
            padding: 40px;
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
        }

        .button-group {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Status Badge */
        .status-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #ec268f;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Footer */
        .invoice-footer {
            background: #0b0c0f;
            color: white;
            padding: 30px 40px;
            text-align: center;
            border-top: 3px solid #ec268f;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-info {
            text-align: left;
        }

        .footer-info h3 {
            color: #ec268f;
            margin-bottom: 8px;
        }

        .footer-contact {
            text-align: right;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .invoice-container {
                margin: 0;
                box-shadow: none;
            }

            .invoice-header {
                padding: 30px 20px;
            }

            .company-info {
                flex-direction: column;
                gap: 20px;
            }

            .invoice-details {
                text-align: center;
            }

            .invoice-title h1 {
                font-size: 2em;
            }

            .invoice-content {
                padding: 20px;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .button-group {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                max-width: 300px;
            }

            .footer-content {
                flex-direction: column;
                gap: 15px;
            }

            .footer-info,
            .footer-contact {
                text-align: center;
            }
        }

        @media print {
            body {
                background: white;
            }

            .invoice-container {
                box-shadow: none;
                margin: 0;
            }

            .btn {
                display: none;
            }

            .signature-controls {
                display: none;
            }
        }
    </style>
</head>
<body>

    <body class="home wp-singular page-template-default page page-id-7366 wp-theme-hotel-lux wp-child-theme-hotel-lux-child tribe-no-js">


    <!-- Start Page -->
    <div id="page" class="csstransition chrome_only cmsmasters_liquid fixed_header enable_header_top cmsmasters_heading_after_header cmsmasters_tribe_events_views_v2 cmsmasters_tribe_events_style_mode_tribe hfeed site">

        <!-- Start Main -->
        <div id="main">

            <!-- Start Header -->
            <header id="header" class="header_fullwidth">
                <div class="header_top" data-height="32">
                    <div class="header_top_outer">
                        <div class="header_top_inner">
                            <div class="header_top_right">
                                <div class="social_wrap">
                                    <div class="social_wrap_inner">
                                        <ul>
                                            <li>
                                                <a href="https://www.instagram.com/blackpearllimousine/" class="cmsmasters_social_icon cmsmasters_social_icon_1 cmsmasters-icon-instagram" title="Instagram" target="_blank"></a>
                                            </li>
                                            <li>
                                                <a href="https://www.youtube.com/channel/UCYnKMnIiPCDfRD9157YOTOg" class="cmsmasters_social_icon cmsmasters_social_icon_2 cmsmasters-icon-youtube" title="youtube" target="_blank"></a>
                                            </li>
                                            <li>
                                                <a href="https://www.facebook.com/BlackPearlLuxuryLimousines/" class="cmsmasters_social_icon cmsmasters_social_icon_3 cmsmasters-icon-facebook-squared" title="Facebook" target="_blank"></a>
                                            </li>
                                            <li>
                                                <a href="https://www.tiktok.com/@blackpearllimo" class="cmsmasters_social_icon cmsmasters_social_icon_4 cmsmasters-icon-tumblr" title="Tik Tok" target="_blank"></a>
                                            </li>
                                           
                                           
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="header_top_left">
                                <div class="meta_wrap"><span class="contact_widget_phone cmsmasters_theme_icon_user_phone"><span class="tel">Call Us:  <a href="tel:8665466740">866.546.6740</a></span></span>

                                    <span class="contact_widget_phone cmsmasters_theme_icon_user_wa"><span class="tel"><a href="https://wa.me/8665466740">Let's Chat</a></span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="header_top_but closed"><span class="cmsmasters_theme_icon_slide_bottom"></span></div>
                </div>
                <div class="header_mid" data-height="70">
                    <div class="header_mid_outer">
                        <div class="header_mid_inner">
                            <div class="logo_wrap"><a href="https://blackpearllimousine.com/" title="Black Pearl Limousine" class="logo">
                                    <img src="https://blackpearllimousine.com/wp-content/uploads/2019/03/bpl_logo.png" alt="Black Pearl Limousine" />
                                <img class="logo_retina" src="https://blackpearllimousine.com/wp-content/uploads/2019/03/bpl_logo_ratina.png" alt="Black Pearl Limousine" width="100" height="35" />
                                </a>
                                                                <a href="https://blackpearllimousine.com/" title="Black Pearl Limousine" class="logo logo_small">
                                    <img src="https://blackpearllimousine.com/wp-content/uploads/2019/03/logo_mobile.png" alt="Black Pearl Limousine" />
                                <img class="logo_retina logo_small" src="https://blackpearllimousine.com/wp-content/uploads/2019/03/logo_mobile.png" alt="Black Pearl Limousine" width="60" height="60" />
                                </a>
                            </div>
                            <div class="cmsmasters_header_button_wrap"><a href="http://blackpearllimousine.com/reservations/" class="cmsmasters_header_button"><span>RESERVE NOW</span></a></div>
                            <div class="resp_mid_nav_wrap">
                                <div class="resp_mid_nav_outer"><a class="responsive_nav resp_mid_nav" href="javascript:void(0)"><span></span></a></div>
                            </div>
                            <!-- Start Navigation -->
                            <div class="mid_nav_wrap">
                                <nav>
                                    <div class="menu-main-menu-container">
                                        <ul id="navigation" class="mid_nav navigation">
                                            <li id="menu-item-15257" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home current-menu-item page_item page-item-7366 current_page_item menu-item-15257 menu-item-depth-0"><a href="https://blackpearllimousine.com/"><span class="nav_item_wrap"><span class="nav_title">Home</span></span></a></li>
                                            <li id="menu-item-15024" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-has-children menu-item-15024 menu-item-depth-0"><a href="https://blackpearllimousine.com/limo-about-us/"><span class="nav_item_wrap"><span class="nav_title">About Us</span></span></a>
                                                <ul class="sub-menu">
                                                    <li id="menu-item-15307" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-15307 menu-item-depth-1"><a href="https://blackpearllimousine.com/testimonials/"><span class="nav_item_wrap"><span class="nav_title">Testimonials</span></span></a> </li>
                                                </ul>
                                            </li>
                                            <li id="menu-item-14900" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-14900 menu-item-depth-0"><a href="#"><span class="nav_item_wrap"><span class="nav_title">Services</span></span></a>
                                                <ul class="sub-menu">
                                                    <li id="menu-item-14840" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14840 menu-item-depth-1"><a href="https://blackpearllimousine.com/services/airport-car-service/"><span class="nav_item_wrap"><span class="nav_title">Airport Car Service</span></span></a> </li>
                                                    <li id="menu-item-14841" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14841 menu-item-depth-1"><a href="https://blackpearllimousine.com/services/anniversary-hourly-limo-service/"><span class="nav_item_wrap"><span class="nav_title">Anniversary Hourly Limo Service</span></span></a> </li>
                                                    <li id="menu-item-14842" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14842 menu-item-depth-1"><a href="https://blackpearllimousine.com/services/bachelor-bachelorette-parties/"><span class="nav_item_wrap"><span class="nav_title">Bachelor-Bachelorette Parties</span></span></a> </li>
                                                    <li id="menu-item-15458" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-15458 menu-item-depth-1"><a href="https://blackpearllimousine.com/services/bar-bat-mitzvah/"><span class="nav_item_wrap"><span class="nav_title">Bar/Bat Mitzvah</span></span></a> </li>
                                                    <li id="menu-item-14843" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14843 menu-item-depth-1"><a href="https://blackpearllimousine.com/services/birthday-parties/"><span class="nav_item_wrap"><span class="nav_title">Birthday Parties</span></span></a> </li>
                                                    <li id="menu-item-14844" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14844 menu-item-depth-1"><a href="https://blackpearllimousine.com/services/corporate-events-clients/"><span class="nav_item_wrap"><span class="nav_title">Corporate Clients</span></span></a> </li>
                                                    <li id="menu-item-14845" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14845 menu-item-depth-1"><a href="https://blackpearllimousine.com/services/engagement-proposals/"><span class="nav_item_wrap"><span class="nav_title">Engagement Proposals</span></span></a> </li>
                                                    <li id="menu-item-15391" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-15391 menu-item-depth-1"><a href="https://blackpearllimousine.com/services/event-transportation-management/"><span class="nav_item_wrap"><span class="nav_title">Event Transportation Management</span></span></a> </li>
                                                    <li id="menu-item-14846" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14846 menu-item-depth-1"><a href="https://blackpearllimousine.com/services/executive-airports/"><span class="nav_item_wrap"><span class="nav_title">Executive Airports</span></span></a> </li>
                                                    <li id="menu-item-14848" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14848 menu-item-depth-1"><a href="https://blackpearllimousine.com/services/prom-stretch-limos/"><span class="nav_item_wrap"><span class="nav_title">Prom Stretch Limos</span></span></a> </li>
                                                    <li id="menu-item-14849" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14849 menu-item-depth-1"><a href="https://blackpearllimousine.com/services/seaport-transfers/"><span class="nav_item_wrap"><span class="nav_title">Seaport Transfers</span></span></a> </li>
                                                    <li id="menu-item-14850" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14850 menu-item-depth-1"><a href="https://blackpearllimousine.com/services/sporting-events/"><span class="nav_item_wrap"><span class="nav_title">Sporting Events</span></span></a> </li>
                                                    <li id="menu-item-14851" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14851 menu-item-depth-1"><a href="https://blackpearllimousine.com/services/sweet-16s-and-quinces/"><span class="nav_item_wrap"><span class="nav_title">Sweet 16s and Quinces</span></span></a> </li>
                                                    <li id="menu-item-15605" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-15605 menu-item-depth-1"><a href="https://blackpearllimousine.com/services/team-travel/"><span class="nav_item_wrap"><span class="nav_title">Team Travel</span></span></a> </li>
                                                    <li id="menu-item-14852" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14852 menu-item-depth-1"><a href="https://blackpearllimousine.com/services/wedding-limo-service/"><span class="nav_item_wrap"><span class="nav_title">Wedding Limo Service</span></span></a> </li>
                                                </ul>
                                            </li>
                                            <li id="menu-item-14853" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14853 menu-item-depth-0"><a href="https://blackpearllimousine.com/locations-service/"><span class="nav_item_wrap"><span class="nav_title">Service areas</span></span></a></li>
                                            <li id="menu-item-14660" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14660 menu-item-depth-0"><a href="https://blackpearllimousine.com/reservations/"><span class="nav_item_wrap"><span class="nav_title">Reservations</span></span></a></li>
                                            <li id="menu-item-14659" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-has-children menu-item-14659 menu-item-depth-0"><a href="https://blackpearllimousine.com/contact-us/"><span class="nav_item_wrap"><span class="nav_title">Contact Us</span></span></a>
                                                <ul class="sub-menu">
                                                    <li id="menu-item-15015" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-15015 menu-item-depth-1"><a href="https://blackpearllimousine.com/contact-us/servicing-tri-county-area/"><span class="nav_item_wrap"><span class="nav_title">Servicing South Florida’s Tri-county Area</span></span></a> </li>
                                                </ul>
                                            </li>
                                            <li id="menu-item-15462" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-15462 menu-item-depth-0"><a href="https://blackpearllimousine.com/bpl-vlog/"><span class="nav_item_wrap"><span class="nav_title">BPL Vlog</span></span></a></li>
                                            <li id="menu-item-14658" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14658 menu-item-depth-0"><a href="https://blackpearllimousine.com/blog/"><span class="nav_item_wrap"><span class="nav_title">Blog</span></span></a></li>
                                        </ul>
                                    </div>
                                </nav>
                            </div>
                            <!-- Finish Navigation -->
                        </div>
                    </div>
                </div>
            </header>
            <div class="invoice-container">
                <!-- Invoice Header -->
                <!-- <div class="invoice-header">
                    <div class="status-badge">Agreement Pending</div>
                    <div class="invoice-header-content">
                        <div class="company-info">
                            <div class="company-logo">Black Pearl</div>
                            <div class="invoice-details">
                                <div class="invoice-number">AGREE-<?php echo date('Y') . '-' . str_pad((isset($_GET['id']) ? $_GET['id'] : '001'), 4, '0', STR_PAD_LEFT); ?></div>
                                <div class="invoice-date"><?php echo date('F d, Y'); ?></div>
                            </div>
                        </div>
                        <div class="invoice-title">
                            <h1>Transportation Service Agreement</h1>
                            <p class="invoice-subtitle">Professional Limousine Services & Payment Authorization</p>
                        </div>
                    </div>
                </div> -->

                <!-- Invoice Content -->
                <div class="invoice-content">
                    <!-- Customer Information -->
                    <div class="section">
                        <div class="section-header">
                            <i class="fas fa-user-tie"></i>
                            Customer Information
                        </div>
                        <div class="section-content">
                            <div class="info-grid">
                                <div class="info-card">
                                    <h3><i class="fas fa-id-card"></i> Personal Details</h3>
                                    <div class="info-item">
                                        <span class="info-label">Full Name:</span>
                                        <span class="info-value"><?php echo htmlspecialchars(($lead['first_name'] ?? '') . ' ' . ($lead['last_name'] ?? '')); ?></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Email :</span>
                                        <span class="info-value"><?php echo htmlspecialchars($lead['email'] ?? ''); ?></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Phone Number:</span>
                                        <span class="info-value"><?php echo htmlspecialchars($lead['phone'] ?? ''); ?></span>
                                    </div>
                                </div>

                                <div class="info-card">
                                    <h3><i class="fas fa-map-marked-alt"></i> Trip Details</h3>
                                    <div class="info-item">
                                        <span class="info-label">Pickup Location:</span>
                                        <span class="info-value"><?php echo htmlspecialchars($lead['pickup'] ?? ''); ?></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Destination:</span>
                                        <span class="info-value"><?php echo htmlspecialchars($lead['destination'] ?? ''); ?></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Service Date:</span>
                                        <span class="info-value"><?php echo htmlspecialchars($lead['pickup_date'] ?? ''); ?></span>
                                    </div>
                                </div>

                                <div class="info-card">
                                    <h3><i class="fas fa-car-side"></i> Service Details</h3>
                                    <div class="info-item">
                                        <span class="info-label">Service Type:</span>
                                        <span class="info-value"><?php echo htmlspecialchars($lead['service_type'] ?? ''); ?></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Passengers:</span>
                                        <span class="info-value"><?php echo htmlspecialchars($lead['passengers'] ?? ''); ?> persons</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Duration:</span>
                                        <span class="info-value"><?php echo htmlspecialchars($lead['service_length'] ?? ''); ?> hours</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Service Summary -->
                    <div class="section">
                        <div class="section-header">
                            <i class="fas fa-calculator"></i>
                            Service Summary & Pricing
                        </div>
                        <div class="section-content">
                            <div class="summary-section">
                                <div class="summary-grid">
                                    <div class="summary-item">
                                        <div class="summary-label">Distance</div>
                                        <div class="summary-value"><?php echo htmlspecialchars($lead['distance'] ?? '0 miles'); ?></div>
                                    </div>
                                    <div class="summary-item">
                                        <div class="summary-label">Travel Time</div>
                                        <div class="summary-value"><?php echo htmlspecialchars($lead['duration'] ?? '0 minutes'); ?></div>
                                    </div>
                                    <div class="summary-item">
                                        <div class="summary-label">Base Rate</div>
                                        <div class="summary-value"><?php echo htmlspecialchars($lead['rate'] ?? '$0.00'); ?>/hour</div>
                                    </div>
                                    <div class="summary-item">
                                        <div class="summary-label">Total Amount</div>
                                        <div class="summary-value total"><?php echo htmlspecialchars($lead['total_price'] ?? '$0.00'); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Information -->
                    <div class="section">
                        <div class="section-header">
                            <i class="fas fa-credit-card"></i>
                            Payment Information
                        </div>
                        <div class="section-content">
                            <form id="payment-form" method="POST" action="">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($_GET['id'] ?? ''); ?>">

                                <div class="payment-form">
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label for="card_name">Cardholder Full Name</label>
                                            <input type="text" id="card_name" name="card_name" required placeholder="John Smith">
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group">
                                            <label for="card_number">Card Number</label>
                                            <input type="text" id="card_number" name="card_number" required placeholder="1234 5678 9012 3456" maxlength="19" class="card-input">
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group">
                                            <label for="expiry">Expiration Date</label>
                                            <input type="text" id="expiry" name="expiry" required placeholder="MM/YY" maxlength="5">
                                        </div>
                                        <div class="form-group">
                                            <label for="cvv">CVV Code</label>
                                            <input type="text" id="cvv" name="cvv" required placeholder="123" maxlength="4">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Digital Signature -->
                    <div class="section">
                        <div class="section-header">
                            <i class="fas fa-signature"></i>
                            Digital Signature
                        </div>
                        <div class="section-content">
                            <div class="signature-section">
                                <p style="margin-bottom: 20px; color: #495057; font-weight: 500;">
                                    Please sign below to confirm your agreement to the terms and conditions:
                                </p>
                                <canvas id="signature-pad" class="signature-pad" width="800" height="180"></canvas>
                                <div class="signature-controls">
                                    <button type="button" class="btn btn-secondary" id="clear-signature">
                                        <i class="fas fa-trash"></i> Clear Signature
                                    </button>
                                    <button type="button" class="btn btn-primary" id="save-signature">
                                        <i class="fas fa-save"></i> Confirm Signature
                                    </button>
                                </div>
                                <input type="hidden" id="signature-data" name="signature_data">
                            </div>
                        </div>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="section">
                        <div class="section-header">
                            <i class="fas fa-file-contract"></i>
                            Terms & Conditions
                        </div>
                        <div class="section-content">
                            <div class="terms-section">
                                <div class="terms-text">
                                    <p><strong>1. Service Agreement:</strong> By signing this agreement, you acknowledge and accept all terms and conditions for transportation services provided by Black Pearl Limousine.</p>

                                    <p><strong>2. Payment Terms:</strong> Full payment is due at the time of booking. All charges are final and non-refundable unless cancelled 24 hours in advance.</p>

                                    <p><strong>3. Liability:</strong> Black Pearl Limousine is not responsible for lost or damaged items, delays due to traffic, weather, or other unforeseen circumstances.</p>

                                    <p><strong>4. Conduct:</strong> Passengers are expected to conduct themselves appropriately. Any damage to the vehicle or excessive cleaning required will result in additional charges.</p>

                                    <p><strong>5. Cancellation Policy:</strong> Cancellations must be made at least 24 hours in advance. Late cancellations will incur a 50% cancellation fee.</p>

                                    <p><strong>6. Agreement:</strong> This agreement constitutes the entire understanding between the parties and supersedes all prior agreements.</p>
                                </div>

                                <div class="checkbox-group">
                                    <input type="checkbox" id="accept-terms" name="accept_terms" required>
                                    <label for="accept-terms">
                                        I have read, understood, and agree to the terms and conditions above. I authorize Black Pearl Limousine to charge the total amount to the payment method provided.
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <div class="button-group">
                        <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                            <i class="fas fa-arrow-left"></i> Back to Quote
                        </button>
                        <button type="button" class="btn btn-primary" onclick="window.print()">
                            <i class="fas fa-print"></i> Print Agreement
                        </button>
                        <button type="submit" form="payment-form" name="submit_agreement" class="btn btn-success">
                            <i class="fas fa-check-circle"></i> Complete & Pay
                        </button>
                    </div>
                </div>

               
            </div>
            <div id="bottom" class="cmsmasters_color_scheme_first">
        <div class="bottom_bg">
            <div class="bottom_outer">
                <div class="bottom_inner sidebar_layout_14141414">
                    <aside id="custom_html-2" class="widget_text widget widget_custom_html">
                        <h3 class="widgettitle">INFO</h3>
                        <div class="textwidget custom-html-widget">
                            <div class="footer-contact-info">
                                <ul>
                                    <li class="info-address">Serving Dade, Broward, Palm Beach</li>
                                    <li class="info-email"><a href="mailto:clientservices@blackpearllimousine.com">clientservices@blackpearllimousine.com</a></li>
                                    <li class="info-call">Call Us: <a href="tel:8665466740">866.546.6740</li>
                                    <li class="info-wa"><a href="https://wa.me/8665466740">Let's Chat!</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </aside>
                    <aside id="custom_html-5" class="widget_text widget widget_custom_html">
                        <h3 class="widgettitle">About</h3>
                        <div class="textwidget custom-html-widget">
                            <ul>
                                <li><a href="http://blackpearllimousine.com/limo-about-us/">About Us</a></li>
                                <li><a href="http://blackpearllimousine.com/services/">Services</a></li>
                                <li><a href=" http://blackpearllimousine.com/recommended-service-providers/">Recommended Service Providers</a></li>
                                <li><a href="http://blackpearllimousine.com/reservation/">Reserve Now</a></li>
                            </ul>
                        </div>
                    </aside>
                    <aside id="text-2" class="widget widget_text">
                        <h3 class="widgettitle">Subscribe to BPL</h3>
                        <div class="textwidget">
                            <div class="tnp tnp-subscription">
                                <p><b>Monthly Newsletter</b></p>
                                <p>Get travel tips, heads-up on South Florida events, promotions &amp; more!</p>
                                <script>
                                    (function() {
                                        window.mc4wp = window.mc4wp || {
                                            listeners: [],
                                            forms: {
                                                on: function(evt, cb) {
                                                    window.mc4wp.listeners.push({
                                                        event: evt,
                                                        callback: cb
                                                    });
                                                }
                                            }
                                        }
                                    })();
                                </script>
                                <!-- Mailchimp for WordPress v4.9.11 - https://wordpress.org/plugins/mailchimp-for-wp/ -->
                                <form id="mc4wp-form-2" class="mc4wp-form mc4wp-form-15467" method="post" data-id="15467" data-name="SUBSCRIBE TO BPL">
                                    <div class="mc4wp-form-fields">
                                        <div class="tnp-field tnp-field-email">


                                            <input class="tnp-email" type="email" name="EMAIL" placeholder="Your email address" required />
                                        </div>


                                        <div class="tnp-field tnp-field-button">

                                            <input class="tnp-text" type="text" name="FNAME" placeholder="Full Name" required="">
                                        </div>

                                        <div class="tnp-field tnp-field-button">
                                            <input class="tnp-submit" type="submit" value="SUBSCRIBE " />
                                        </div>

                                    </div><label style="display: none !important;">Leave this field empty if you're human: <input type="text" name="_mc4wp_honeypot" value="" tabindex="-1" autocomplete="off" /></label><input type="hidden" name="_mc4wp_timestamp"
                                        value="1760620835" /><input type="hidden" name="_mc4wp_form_id" value="15467" /><input type="hidden" name="_mc4wp_form_element_id" value="mc4wp-form-2" />
                                    <div class="mc4wp-response"></div>
                                </form>
                                <!-- / Mailchimp for WordPress Plugin -->
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>

    <script>
        // Card number formatting
        document.getElementById('card_number').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
            let formatted = value.replace(/(\d{4})(?=\d)/g, '$1 ');
            e.target.value = formatted;
        });

        // Expiry date formatting
        document.getElementById('expiry').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });

        // CVV formatting
        document.getElementById('cvv').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
        });

        // Signature pad functionality
        const canvas = document.getElementById('signature-pad');
        const ctx = canvas.getContext('2d');
        let drawing = false;

        // Set canvas size
        function resizeCanvas() {
            const rect = canvas.getBoundingClientRect();
            canvas.width = rect.width;
            canvas.height = rect.height;
            ctx.strokeStyle = '#ec268f';
            ctx.lineWidth = 2;
            ctx.lineCap = 'round';
        }

        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        // Drawing functions
        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDrawing);
        canvas.addEventListener('mouseout', stopDrawing);

        canvas.addEventListener('touchstart', handleTouch);
        canvas.addEventListener('touchmove', handleTouch);
        canvas.addEventListener('touchend', stopDrawing);

        function startDrawing(e) {
            drawing = true;
            draw(e);
        }

        function draw(e) {
            if (!drawing) return;

            e.preventDefault();
            const rect = canvas.getBoundingClientRect();
            const x = (e.clientX || e.touches[0].clientX) - rect.left;
            const y = (e.clientY || e.touches[0].clientY) - rect.top;

            ctx.lineTo(x, y);
            ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(x, y);
        }

        function stopDrawing() {
            drawing = false;
            ctx.beginPath();
        }

        function handleTouch(e) {
            e.preventDefault();
            const touch = e.touches[0];
            const mouseEvent = new MouseEvent('mousemove', {
                clientX: touch.clientX,
                clientY: touch.clientY
            });
            canvas.dispatchEvent(mouseEvent);
        }

        // Clear signature
        document.getElementById('clear-signature').addEventListener('click', function() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        });

        // Save signature
        document.getElementById('save-signature').addEventListener('click', function() {
            const signatureData = canvas.toDataURL();
            document.getElementById('signature-data').value = signatureData;
            alert('Signature saved successfully!');
        });

        // Form validation
        document.getElementById('payment-form').addEventListener('submit', function(e) {
            const requiredFields = ['card_name', 'card_number', 'expiry', 'cvv'];
            let isValid = true;

            requiredFields.forEach(field => {
                const input = document.getElementById(field);
                if (!input.value.trim()) {
                    input.style.borderColor = '#dc3545';
                    isValid = false;
                } else {
                    input.style.borderColor = '#28a745';
                }
            });

            // Check signature
            const signatureData = document.getElementById('signature-data').value;
            if (!signatureData) {
                alert('Please provide your signature.');
                isValid = false;
            }

            // Check terms acceptance
            const acceptTerms = document.getElementById('accept-terms');
            if (!acceptTerms.checked) {
                alert('Please accept the terms and conditions.');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });

        // Print functionality
        window.addEventListener('beforeprint', function() {
            document.querySelector('.status-badge').textContent = 'AGREEMENT COMPLETED';
            document.querySelector('.status-badge').style.background = '#28a745';
        });
    </script>
</body>
</html>