const path = require('path');
const webpack = require('webpack');

const { CleanWebpackPlugin } = require('clean-webpack-plugin');
const BrowserSyncPlugin = require('browser-sync-webpack-plugin');

module.exports = {
    entry: './index.js',
    output: {
        filename: 'bundle.js',
        path: path.resolve(__dirname, './dist'),
    },
    mode: 'development',
    target: "node",
    module: {
        rules: [
            {
                test: /.*\.(gif|png|jpe?g)$/i,
                use: [
                    {
                      loader: 'url-loader',
                      options: {
                        name: '/images/[name]_[hash:7].[ext]',
                      }
                    },
                  ]
            },
            {
                test:/\.(xml)$/,
                use: [
                    'xml-loader'
                ]
            },
            {
                test:/\.css$/,
                use: [
                    'style-loader', 'css-loader'
                ]
            },
            {
                test:/\.scss$/,
                use: [
                    'style-loader',  'css-loader', 'postcss-loader', 'sass-loader'
                ]
            },
            {
                test:/\.(woff2|woff|ttf|eot)$/,
                use: [
                    {   
                        loader: 'url-loader',
                        options: {
                            name: '[name].[ext]',
                            outputPath: 'fonts/'
                        }
                    }
                ]
            },
            {
                test: /\.js$/,
                exclude: /node_modules/,
                use: {
                    loader: 'babel-loader',
                    options: {
                         presets: ['@babel/env'],
                         plugins: ['transform-class-properties']
                    }
                }
            }
        ]
    },
	plugins: [
        new CleanWebpackPlugin(),
        new webpack.ProvidePlugin({
            $: 'jQuery',
            'jQuery': 'jQuery'
        }),
		new BrowserSyncPlugin({
		    proxy: 'jeffreeve-2020.local:8888',
		    port: 3000,
		    files: [
		        '**/*.php'
            ]
            ,
		    // ghostMode: {
		    //     clicks: false,
		    //     location: false,
		    //     forms: false,
		    //     scroll: false
		    // },
		    // injectChanges: true,
		    // logFileChanges: true,
		    // logLevel: 'debug',
		    // logPrefix: 'webpack',
		    // notify: true,
		    // reloadDelay: 0
		})
	]
}