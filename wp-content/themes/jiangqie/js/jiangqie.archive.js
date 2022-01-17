jQuery(document).ready(function ($) {

    // var gCatId = '';
    var loading = false;
    var nomore = false;

    var start = $("input[name='start']").val();

    function loadPosts() {
        if (nomore) {
            return;
        }

        if (loading) {
            return;
        }
        loading = true;
        $('.spinner').show();

        let params = {
            action: 'ajax_load_posts',
            start: start
        };
        
        if (gCatId) {
            params.cat = gCatId;
        }
        
        if (gTagId) {
            params.tag_id = gTagId;
        }

        $.post("/wp-admin/admin-ajax.php", params,
            function (posts, status) {

                nomore = posts.length < 10;

                // console.log(posts);
                // console.log($('.post-div').length);
                // alert("Data: " + data + "\nStatus: " + status);
                let tabbox = $('.base-box');

                for (let i = 0; i < posts.length; i++) {
                    let post = posts[i];
                    let element = '';
                    if (post.thumbnail ) {
                        element = '<div class="post-div simple-item simple-left-side">'
                        element += '<div class="simple-img simple-left-img">'
                        element += '<a href="' + post.link + '" title="' + post.cat_name + '">'
                        element += '<strong>' + post.cat_name + '</strong>'
                        element += '<img alt="" src="' + post.thumbnail + '" />'
                        element += '</a>'
                        element += '</div>'
                        element += '<div class="simple-content">'
                        element += '<h2>'

                        if (post.stick) {
                            element += '<strong>置顶</strong>'
                        }
                        
                        element += '<a href="' + post.link + '" title="">' + post.title + '</a>'
                        element += '</h2>'
                        element += '<p>' + post.excerpt + '</p>'
                        element += '<p class="simple-info">'

                        if (post.author_avatar != '' || post.author_name != '') {
                            element += '<a href="' + post.author_link + '" title="' + post.author_name + '">'

                            if (post.author_avatar != '') {
                                element += post.author_avatar
                            }

                            if (post.author_name != '') {
                                element += '<em>' + post.author_name + '</em>'
                            }

                            element += '</a> · '
                        }

                        if (post.views_count != '') {
                            element += '<cite>浏览 ' + post.views_count + '</cite> · '
                        }

                        if (post.thumbup_count != '') {
                            element += '<cite>点赞 ' + post.thumbup_count + '</cite> · '
                        }

                        if (post.comment_count != '') {
                            element += '<cite>评论 ' + post.comment_count + '</cite> · '
                        }

                        element += '<cite>' + post.time + '</cite>'

                        element += '</p></div></div>'

                        if(i%4==0 && i>0){
                            // element += '<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>\n' +
                            //     '<ins class="adsbygoogle"\n' +
                            //     '     style="display:block"\n' +
                            //     '     data-ad-format="fluid"\n' +
                            //     '     data-ad-layout-key="-fb+5w+4e-db+86"\n' +
                            //     '     data-ad-client="ca-pub-6243451787655828"\n' +
                            //     '     data-ad-slot="9254913963"></ins>\n' +
                            //     '<script>\n' +
                            //     '     (adsbygoogle = window.adsbygoogle || []).push({});\n' +
                            //     '</script>'
                        }
                    } else {
                        element += '<div class="post-div simple-item">'
                        element += '<div class="simple-content">'
                        element += '<h2>'

                        if (post.stick) {
                            element += '<strong>置顶</strong>'
                        }
                        
                        element += '<a href="' + post.link + '" title="">' + post.title + '</a>'
                        element += '</h2>'
                        element += '<p>' + post.excerpt + '</p>'
                        element += '<p class="simple-info">'

                        if (post.author_avatar != '' || post.author_name != '') {
                            element += '<a href="' + post.author_link + '" title="' + post.author_name + '">'

                            if (post.author_avatar != '') {
                                element += post.author_avatar
                            }

                            if (post.author_name != '') {
                                element += '<em>' + post.author_name + '</em>'
                            }

                            element += '</a> · '
                        }

                        if (post.views_count != '') {
                            element += '<cite>浏览 ' + post.views_count + '</cite> · '
                        }

                        if (post.thumbup_count != '') {
                            element += '<cite>点赞 ' + post.thumbup_count + '</cite> · '
                        }

                        if (post.comment_count != '') {
                            element += '<cite>评论 ' + post.comment_count + '</cite> · '
                        }

                        element += '<cite>' + post.time + '</cite>'
                        
                        element += '</p></div></div>'
                    }
                    tabbox.append(element);
                }

                loading = false;
                $('.spinner').hide();
            });
    }

    loadPosts();

});